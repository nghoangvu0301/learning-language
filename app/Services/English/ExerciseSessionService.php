<?php

namespace App\Services\English;

use App\Models\ExerciseAnswer;
use App\Models\ExerciseQuestion;
use App\Models\ExerciseSession;
use App\Models\ExerciseMcqOption;
use App\Models\Vocabulary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExerciseSessionService
{
    private const QUESTION_COUNT = 20;

    /**
     * ═══════════════════════════════════════════════════════
     * GENERATE - Tạo câu hỏi, KHÔNG ghi DB
     * ═══════════════════════════════════════════════════════
     * Trả về: token (encrypted payload) + questions payload
     * DB không có gì cho đến khi submit
     */
public function generate(Request $request)
{
    $validator = Validator::make($request->all(), [
        'direction'    => 'required|integer|in:1,2',
        'scoring_mode' => 'required|in:A,C,MCQ,mcq',
        'session_type' => 'nullable|in:fill,mcq',
        'count'        => 'nullable|integer|min:1|max:100',
        'letter'       => 'nullable|string|in:a,b,c,d,e,f,g,h,i,j,k,l,m,n,o,p,q,r,s,t,u,v,w,x,y,z,all',
        'redo_session_id' => 'nullable|integer|exists:exercise_sessions,id',
    ]);

    if ($validator->fails()) {
        return response()->json(['message' => 'Dữ liệu không hợp lệ', 'errors' => $validator->errors()], 422);
    }

    $userId      = Auth::id();
    $direction   = (int) $request->input('direction');
    $scoringMode = $request->input('scoring_mode');
    $sessionType = $request->input('session_type', 'fill');
    $count       = (int) ($request->input('count') ?? self::QUESTION_COUNT);
    $letter      = $request->input('letter', 'all');
    $redoSessionId = $request->input('redo_session_id');
    $parentSessionId = null; // 🔥 KHỞI TẠO

    // ── Chọn từ vựng ────────────────────────────────────
    $vocabularies = collect();
    $remaining = 0;
    $total = 0;

    // NẾU LÀ LÀM LẠI, LẤY TỪ VỰNG TỪ SESSION CŨ
    if ($redoSessionId) {
        $oldSession = ExerciseSession::find($redoSessionId);
        if ($oldSession) {
            $snapshot = $oldSession->snapshot_questions ?? [];
            $vocabularyIds = collect($snapshot)->pluck('vocabulary_id')->filter()->toArray();
            
            if (!empty($vocabularyIds)) {
                $vocabularies = Vocabulary::whereIn('id', $vocabularyIds)
                    ->orderByRaw("FIELD(id, " . implode(',', $vocabularyIds) . ")")
                    ->get();
                $remaining = 0;
                $total = $vocabularies->count();
                // 🔥 LẤY parent_session_id
                $parentSessionId = $oldSession->parent_session_id ?: $oldSession->id;
            }
        }
    }

    // Nếu không phải làm lại hoặc không có từ vựng cũ, random từ mới
    if ($vocabularies->isEmpty()) {
        $result = $this->pickVocabularies($userId, $count, $letter, $sessionType);

        if ($result['empty']) {
            $msg = $letter !== 'all'
                ? '🎉 Bạn đã học hết tất cả từ bắt đầu bằng "' . strtoupper($letter) . '"!'
                : '🎉 Bạn đã học hết tất cả từ vựng!';
            $msg .= ' Vui lòng xóa lịch sử để bắt đầu lại.';

            return response()->json([
                'message'       => $msg,
                'completed_all' => true,
                'total_words'   => $result['total'],
            ], 400);
        }

        $vocabularies = $result['vocabularies'];
        $remaining = $result['remaining'];
        $total = $result['total'];
    }

    // ── Đảm bảo phiên âm ────────────────────────────────
    $vocabularies = $this->ensurePronunciations($vocabularies);

    // ── Build payload câu hỏi (không có DB ID) ──────────
    $questionsPayload = $this->buildQuestionsPayload($vocabularies, $direction, $sessionType);

    // ── Ký token (không lưu DB) ──────────────────────────
    $token = encrypt([
        'user_id'      => $userId,
        'questions'    => $questionsPayload,
        'session_type' => $sessionType,
        'direction'    => $direction,
        'scoring_mode' => $scoringMode,
        'letter'       => $letter,
        'expires_at'   => now()->addHours(24)->timestamp,
        'parent_session_id' => $parentSessionId, // ✅ ĐÃ CÓ GIÁ TRỊ
    ]);

    return response()->json([
        'token'           => $token,
        'session_type'    => $sessionType,
        'direction'       => $direction,
        'scoring_mode'    => $scoringMode,
        'selected_letter' => $letter,
        'total_questions' => count($questionsPayload),
        'questions'       => $questionsPayload,
        'remaining_words' => $remaining,
        'total_words'     => $total,
    ]);
}

    /**
     * ═══════════════════════════════════════════════════════
     * SUBMIT ALL - Lần đầu tiên ghi DB (1 transaction duy nhất)
     * ═══════════════════════════════════════════════════════
     * Nhận: token + answers → tạo Session + Questions + Options + Answers
     */
    public function submitAll(Request $request, ExerciseScoringService $scoringService)
{
    $validator = Validator::make($request->all(), [
        'token'    => 'required|string',
        'answers'  => 'required|array',
        'answers.*' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json(['message' => 'Dữ liệu không hợp lệ', 'errors' => $validator->errors()], 422);
    }

    // ── Xác thực token ───────────────────────────────────
    try {
        $payload = decrypt($request->input('token'));
    } catch (\Exception $e) {
        return response()->json(['message' => 'Token không hợp lệ hoặc đã hết hạn'], 422);
    }

    $userId = Auth::id();
    if (!$userId || $payload['user_id'] !== $userId) {
        return response()->json(['message' => 'Không có quyền truy cập'], 403);
    }

    if (now()->timestamp > $payload['expires_at']) {
        return response()->json(['message' => 'Bài tập đã hết hạn (quá 24h). Vui lòng bắt đầu bài mới.'], 422);
    }

    $questions   = $payload['questions'];
    $sessionType = $payload['session_type'];
    $direction   = $payload['direction'];
    $scoringMode = $payload['scoring_mode'];
    $answers     = $request->input('answers'); // key = question temp_key
    $parentSessionId = $payload['parent_session_id'] ?? null; // 🆕 LẤY parent_session_id từ token

    // ── 1 Transaction: tạo toàn bộ ──────────────────────
    DB::beginTransaction();
    try {
        // 🆕 TÌM SESSION GỐC (nếu là làm lại)
        $originalSession = null;
        if ($parentSessionId) {
            $originalSession = ExerciseSession::find($parentSessionId);
        }
        
        // 🆕 TÍNH VERSION
        $version = 1;
        if ($originalSession) {
            $maxVersion = ExerciseSession::where('parent_session_id', $originalSession->id)
                ->orWhere('id', $originalSession->id)
                ->max('version');
            $version = ($maxVersion ?? 0) + 1;
        }
        
        // 1. Tạo Session
        $session = ExerciseSession::create([
            'user_id'        => $userId,
            'direction'      => $direction,
            'scoring_mode'   => $scoringMode,
            'session_type'   => $sessionType,
            'parent_session_id' => $parentSessionId, // 🆕 THÊM
            'version'        => $version, // 🆕 THÊM
            'started_at'     => now(),
            'finished_at'    => now(),
            'total_questions' => count($questions),
            'correct_count'  => 0,
            'score_points'   => 0,
        ]);

        $totalCorrect = 0;
        $totalPoints  = 0;
        $results      = [];
        $snapshot     = [];

        foreach ($questions as $idx => $qData) {
            $tempKey = $qData['temp_key'];
            $userAnswer = $answers[$tempKey] ?? null;
            
            // 🆕 TÌM QUESTION (từ session gốc nếu có, hoặc tạo mới)
            $question = null;
            
            if ($originalSession) {
                // LÀM LẠI: tìm question từ session gốc
                $question = ExerciseQuestion::where('exercise_session_id', $originalSession->id)
                    ->where('question_index', $idx)
                    ->first();
            }
            
            // 🆕 CHỈ TẠO QUESTION MỚI NẾU CHƯA CÓ
            if (!$question) {
                $question = $session->questions()->create([
                    'vocabulary_id'  => $qData['vocabulary_id'],
                    'question_type'  => $sessionType,
                    'question_index' => $idx,
                    'prompt_en'      => $qData['prompt_en'],
                    'prompt_vi'      => $qData['prompt_vi'],
                    'answer_en'      => $qData['answer_en'],
                    'answer_vi'      => $qData['answer_vi'],
                ]);

                // 3. Tạo Options nếu là MCQ (CHỈ KHI TẠO QUESTION MỚI)
                if ($sessionType === 'mcq') {
                    foreach ($qData['options'] as $optData) {
                        ExerciseMcqOption::create([
                            'question_id' => $question->id,
                            'option_text' => $optData['option_text'],
                            'is_correct'  => $optData['is_correct'],
                        ]);
                    }
                }
            }
            
            // Lấy options để hiển thị trong snapshot
            $optionsData = null;
            if ($sessionType === 'mcq') {
                $optionsData = $qData['options'] ?? null;
            }

            // 4. Chấm điểm
            $scoring = null;
            if ($userAnswer !== null) {
                if ($sessionType === 'mcq') {
                    $scoring = $scoringService->scoreMcqByIndex(
                        (int) $userAnswer,
                        $qData['options']
                    );
                } else {
                    $expected = $direction == 1 ? $qData['answer_vi'] : $qData['answer_en'];
                    if ($scoringMode === 'A') {
                        $scoring = $scoringService->scoreA($userAnswer, $expected);
                    } else {
                        $promptQuestion = $direction == 1 ? $qData['prompt_en'] : $qData['prompt_vi'];
                        $vocabWord      = $direction == 1 ? $qData['answer_en'] : $qData['answer_vi'];
                        $scoring        = $scoringService->scoreCWithGemini($userAnswer, $expected, $promptQuestion, $vocabWord);
                    }
                }

                // 5. Lưu Answer
                ExerciseAnswer::create([
                    'session_id' => $session->id,  // 🔥 THÊM DÒNG NÀY
                    'exercise_question_id' => $question->id,
                    'user_answer'          => $userAnswer,
                    'is_correct'           => $scoring['is_correct'],
                    'points'               => $scoring['points'],
                    'scoring_detail'       => $scoring['detail'] ?? null,
                ]);

                if ($scoring['is_correct']) {
                    $totalCorrect++;
                    $totalPoints += $scoring['points'];
                }

                $results[] = [
                    'temp_key'   => $tempKey,
                    'is_correct' => $scoring['is_correct'],
                    'points'     => $scoring['points'],
                ];
            }

            // 6. Build snapshot cho lịch sử
            $snapshot[] = [
                'id'            => $question->id,
                'vocabulary_id' => $qData['vocabulary_id'],
                'question_index' => $idx,
                'prompt'        => $qData['prompt'],
                'expected'      => $qData['expected'],
                'type'          => $qData['type'],
                'pronunciation' => $qData['pronunciation'],
                'session_type'  => $sessionType,
                'options'       => $optionsData,
                'user_answer'   => $userAnswer,
                'is_correct'    => isset($scoring) ? $scoring['is_correct'] : null,
                'points'        => isset($scoring) ? $scoring['points'] : null,
            ];
        }

        // 7. Cập nhật session
        $session->update([
            'correct_count'     => $totalCorrect,
            'score_points'      => $totalPoints,
            'snapshot_questions' => $snapshot,
        ]);

        DB::commit();

        return response()->json([
            'success'        => true,
            'session_id'     => $session->id,
            'correct_count'  => $totalCorrect,
            'score_points'   => $totalPoints,
            'total_questions' => $session->total_questions,
            'percentage'     => round(($totalCorrect / max(1, $session->total_questions)) * 100, 2),
            'results'        => $results,
            'message'        => 'Nộp bài thành công!',
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Submit all failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        return response()->json(['message' => 'Có lỗi xảy ra khi nộp bài: ' . $e->getMessage()], 500);
    }
}
    /**
     * ═══════════════════════════════════════════════════════
     * Lấy câu hỏi của session đã hoàn thành (cho lịch sử/chi tiết)
     * ═══════════════════════════════════════════════════════
     */
    public function getSessionQuestions($sessionId)
    {
        $userId  = Auth::id();
        $session = ExerciseSession::where('id', $sessionId)
            ->where('user_id', $userId)
            ->first();

        if (!$session) {
            return response()->json(['message' => 'Không tìm thấy session'], 404);
        }

        return response()->json([
            'session'      => $session,
            'questions'    => $session->snapshot_questions ?? [],
            'session_type' => $session->session_type,
        ]);
    }

    // ════════════════════════════════════════════════════════
    // PRIVATE HELPERS
    // ════════════════════════════════════════════════════════

    /**
     * Chọn từ vựng — lọc theo session_type để fill và mcq có lịch sử riêng biệt
     */
    private function pickVocabularies(int $userId, int $count, string $letter, string $sessionType = 'fill'): array
    {
        // 🔥 Lọc theo cả user_id, session_type VÀ finished_at
        // → fill và mcq có pool từ vựng độc lập với nhau
        $usedVocabIds = ExerciseQuestion::query()
            ->join('exercise_sessions', 'exercise_questions.exercise_session_id', '=', 'exercise_sessions.id')
            ->where('exercise_sessions.user_id', $userId)
            ->where('exercise_sessions.session_type', $sessionType)  // ← KEY: tách riêng fill/mcq
            ->whereNotNull('exercise_sessions.finished_at')
            ->pluck('exercise_questions.vocabulary_id')
            ->unique()
            ->values()
            ->all();

        $baseQuery = fn() => Vocabulary::where(function ($q) use ($userId) {
            $q->where('user_id', $userId)->orWhere('is_public', 1);
        });

        $query = $baseQuery();
        if (!empty($usedVocabIds)) {
            $query->whereNotIn('id', $usedVocabIds);
        }
        if ($letter !== 'all') {
            $query->whereRaw('LOWER(SUBSTR(word, 1, 1)) = ?', [$letter]);
        }

        $available = (clone $query)->count();
        $total     = $baseQuery()->count();

        if ($available === 0) {
            return ['empty' => true, 'total' => $total, 'vocabularies' => collect(), 'remaining' => 0];
        }

        $take         = min($count, $available);
        $vocabularies = $query->inRandomOrder()->limit($take)->get();

        return [
            'empty'        => false,
            'total'        => $total,
            'vocabularies' => $vocabularies,
            'remaining'    => $available - $take,
        ];
    }

    /**
     * Build payload câu hỏi — dùng temp_key thay vì DB ID
     */
    private function buildQuestionsPayload($vocabularies, int $direction, string $sessionType): array
    {
        $payload = [];

        foreach ($vocabularies as $idx => $vocab) {
            $tempKey = 'q_' . $idx;  // temp identifier, không phải DB ID

            $baseData = [
                'temp_key'      => $tempKey,
                'vocabulary_id' => $vocab->id,
                'question_index' => $idx,
                'prompt_en'     => $vocab->word,
                'prompt_vi'     => $vocab->meaning,
                'answer_en'     => $vocab->word,
                'answer_vi'     => $vocab->meaning,
                'prompt'        => $direction == 1 ? $vocab->word : $vocab->meaning,
                'expected'      => $direction == 1 ? $vocab->meaning : $vocab->word,
                'type'          => $vocab->type,
                'pronunciation' => $vocab->pronunciation,
                'session_type'  => $sessionType,
                'meaning'       => $vocab->meaning,
                'definition'    => $vocab->definition ?? $vocab->meaning,
                'word'          => $direction == 1 ? $vocab->meaning : $vocab->word,
                'example'       => $vocab->example,
            ];

            if ($sessionType === 'mcq') {
                $baseData['options'] = $this->generateMcqOptionsPayload($vocab, $direction);
            }

            $payload[] = $baseData;
        }

        return $payload;
    }

    /**
     * Tạo options cho MCQ — dùng temp_index, không ghi DB
     */
    private function generateMcqOptionsPayload($vocab, int $direction): array
    {
        $correctAnswer = $direction == 1 ? $vocab->meaning : $vocab->word;
        $wordType      = $vocab->type;

        $distractors = Vocabulary::where('id', '!=', $vocab->id)
            ->where('type', $wordType)
            ->inRandomOrder()
            ->limit(3)
            ->get();

        if ($distractors->count() < 3) {
            $distractors = Vocabulary::where('id', '!=', $vocab->id)
                ->inRandomOrder()
                ->limit(3)
                ->get();
        }

        $options = [['option_text' => $correctAnswer, 'is_correct' => true]];
        foreach ($distractors as $d) {
            $options[] = [
                'option_text' => $direction == 1 ? $d->meaning : $d->word,
                'is_correct'  => false,
            ];
        }

        shuffle($options);

        // Gán temp_index sau khi shuffle
        foreach ($options as $i => &$opt) {
            $opt['temp_index'] = $i;  // 0, 1, 2, 3 — dùng làm answer value
            $opt['id']         = $i;  // frontend dùng option.id để select
        }

        return $options;
    }

    /**
     * Đảm bảo phiên âm — chỉ gọi API cho từ chưa có
     */
    private function ensurePronunciations($vocabularies)
    {
        $needFetch = $vocabularies->filter(fn($v) => empty($v->pronunciation));

        if ($needFetch->isEmpty()) return $vocabularies;

        foreach ($needFetch as $vocab) {
            $pronunciation = $this->fetchPhoneticFromFreeDictionary($vocab->word);
            if ($pronunciation) {
                $vocab->pronunciation = $pronunciation;
                $vocab->save();
            }
        }

        return $vocabularies;
    }

    private function fetchPhoneticFromFreeDictionary(string $word): ?string
    {
        try {
            $response = Http::timeout(5)->get(
                'https://api.dictionaryapi.dev/api/v2/entries/en/' . urlencode($word)
            );
            if ($response->successful()) {
                foreach ($response->json()[0]['phonetics'] ?? [] as $p) {
                    if (!empty($p['text'])) return trim($p['text'], '/');
                }
            }
        } catch (\Exception $e) {
            Log::warning("Pronunciation fetch failed for: {$word}");
        }
        return null;
    }
}
