<?php

namespace App\Services\Chinese;

use App\Models\ExerciseAnswerChina;
use App\Models\ExerciseQuestionChina;
use App\Models\ExerciseSessionChina;
use App\Models\ExerciseMcqOptionChina;
use App\Models\VocabularyChina;
use App\Models\Radical;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExerciseSessionChinaService
{
    private const QUESTION_COUNT = 20;

    public function generate(Request $request)
    {
        $userId      = Auth::id();
        $sessionType = $request->input('session_type');
        $scoringMode = $request->input('scoring_mode', 'mcq');
        $count       = (int) ($request->input('count') ?? self::QUESTION_COUNT);
        $redoSessionId = $request->input('redo_session_id');
        $parentSessionId = null;

        $vocabularies = collect();
        $remaining = 0;
        $total = 0;

        if ($redoSessionId) {
            $oldSession = ExerciseSessionChina::find($redoSessionId);
            if ($oldSession) {
                $snapshot = $oldSession->snapshot_questions ?? [];
                $vocabularyIds = collect($snapshot)->pluck('vocabulary_id')->filter()->toArray();

                if (!empty($vocabularyIds)) {
                    $vocabularies = VocabularyChina::whereIn('id', $vocabularyIds)
                        ->orderByRaw("FIELD(id, " . implode(',', $vocabularyIds) . ")")
                        ->get();
                    $remaining = 0;
                    $total = $vocabularies->count();
                    $parentSessionId = $oldSession->parent_session_id ?: $oldSession->id;
                }
            }
        }

        if ($vocabularies->isEmpty()) {
            $result = $this->pickVocabularies($userId, $count, $sessionType, $scoringMode);

            if ($result['empty']) {
                return response()->json([
                    'message'       => 'All matching vocabulary items have been covered!',
                    'completed_all' => true,
                    'total_words'   => $result['total'],
                ], 400);
            }

            $vocabularies = $result['vocabularies'];
            $remaining = $result['remaining'];
            $total = $result['total'];
        }

        $questionsPayload = $this->buildQuestionsPayload($vocabularies, $sessionType);

        $token = encrypt([
            'user_id'      => $userId,
            'questions'    => $questionsPayload,
            'session_type' => $sessionType,
            'scoring_mode' => $scoringMode,
            'expires_at'   => now()->addHours(24)->timestamp,
            'parent_session_id' => $parentSessionId,
        ]);

        return response()->json([
            'token'           => $token,
            'session_type'    => $sessionType,
            'total_questions' => count($questionsPayload),
            'questions'       => $questionsPayload,
            'remaining_words' => $remaining,
            'total_words'     => $total,
        ]);
    }

    public function submitAll(Request $request, ExerciseScoringChinaService $scoringService)
    {
        try {
            $payload = decrypt($request->input('token'));
        } catch (\Exception $e) {
            return response()->json(['message' => 'Invalid or expired token'], 422);
        }

        $userId = Auth::id();
        if (!$userId || $payload['user_id'] !== $userId) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if (now()->timestamp > $payload['expires_at']) {
            return response()->json(['message' => 'Exercise expired (over 24h). Please start a new exercise.'], 422);
        }

        $questions   = $payload['questions'];
        $sessionType = $payload['session_type'];
        $scoringMode = $payload['scoring_mode'] ?? 'mcq';
        $answers     = $request->input('answers');
        $parentSessionId = $payload['parent_session_id'] ?? null;

        DB::beginTransaction();
        try {
            $originalSession = null;
            if ($parentSessionId) {
                $originalSession = ExerciseSessionChina::find($parentSessionId);
            }

            $version = 1;
            if ($originalSession) {
                $maxVersion = ExerciseSessionChina::where('parent_session_id', $originalSession->id)
                    ->orWhere('id', $originalSession->id)
                    ->max('version');
                $version = ($maxVersion ?? 0) + 1;
            }

            $session = ExerciseSessionChina::create([
                'user_id'        => $userId,
                'direction'      => 1,
                'scoring_mode'   => strtoupper($scoringMode),
                'session_type'   => $sessionType,
                'parent_session_id' => $parentSessionId,
                'version'        => $version,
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

                $question = null;
                if ($originalSession) {
                    $question = ExerciseQuestionChina::where('exercise_session_id', $originalSession->id)
                        ->where('question_index', $idx)
                        ->first();
                }

                if (!$question) {
                    $question = $session->questions()->create([
                        'vocabulary_id'  => $qData['vocabulary_id'],
                        'question_type'  => $sessionType,
                        'question_index' => $idx,
                        'prompt'         => $qData['prompt'],
                        'expected'       => $qData['expected'],
                        'pinyin_hint'    => $qData['pinyin_hint'] ?? null,
                        'type'           => $qData['type'],
                        'pronunciation'  => $qData['pronunciation'] ?? null,
                    ]);

                    foreach ($qData['options'] as $optData) {
                        ExerciseMcqOptionChina::create([
                            'question_id' => $question->id,
                            'option_text' => $optData['option_text'],
                            'is_correct'  => $optData['is_correct'],
                        ]);
                    }
                }

                $optionsData = $qData['options'] ?? null;
                $scoring = null;

                if ($userAnswer !== null) {
                    if ($scoringMode === 'fill') {
                        $useAi = $payload['use_ai_scoring'] ?? true;
                        $scoring = $scoringService->scoreFill($userAnswer, $qData['expected'], $sessionType, $question, (bool) $useAi);
                    } else {
                        $scoring = $scoringService->scoreMcqByIndex((int) $userAnswer, $qData['options']);
                    }

                    ExerciseAnswerChina::create([
                        'session_id' => $session->id,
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

                $snapshot[] = [
                    'id'            => $question->id,
                    'vocabulary_id' => $qData['vocabulary_id'],
                    'question_index' => $idx,
                    'prompt'        => $qData['prompt'],
                    'expected'      => $qData['expected'],
                    'pinyin_hint'   => $qData['pinyin_hint'] ?? null,
                    'type'          => $qData['type'],
                    'pronunciation' => $qData['pronunciation'] ?? null,
                    'session_type'  => $sessionType,
                    'options'       => $optionsData,
                    'user_answer'   => $userAnswer,
                    'is_correct'    => isset($scoring) ? $scoring['is_correct'] : null,
                    'points'        => isset($scoring) ? $scoring['points'] : null,
                ];
            }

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
                'message'        => 'Exercise submitted successfully!',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Submit all failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

    public function getSessionQuestions($sessionId)
    {
        $userId  = Auth::id();
        $session = ExerciseSessionChina::where('id', $sessionId)
            ->where('user_id', $userId)
            ->first();

        if (!$session) {
            return response()->json(['message' => 'Session not found'], 404);
        }

        return response()->json([
            'session'      => $session,
            'questions'    => $session->snapshot_questions ?? [],
            'session_type' => $session->session_type,
        ]);
    }

    private function pickVocabularies(int $userId, int $count, string $sessionType, string $scoringMode = 'mcq'): array
    {
        $usedVocabIds = ExerciseQuestionChina::query()
            ->join('exercise_sessions_china', 'exercise_questions_china.exercise_session_id', '=', 'exercise_sessions_china.id')
            ->where('exercise_sessions_china.user_id', $userId)
            ->where('exercise_questions_china.question_type', $sessionType)
            ->where('exercise_sessions_china.scoring_mode', strtoupper($scoringMode))
            ->whereNotNull('exercise_sessions_china.finished_at')
            ->pluck('exercise_questions_china.vocabulary_id')
            ->unique()
            ->values()
            ->all();

        $baseQuery = fn() => VocabularyChina::where(function ($q) use ($userId) {
            $q->where('user_id', $userId)->orWhere('is_public', 1);
        });

        $query = $baseQuery();

        if ($sessionType === 'tone') {
            $query->whereNotNull('tone');
        } elseif ($sessionType === 'radical') {
            $query->whereNotNull('radical_id');
        }

        if (!empty($usedVocabIds)) {
            $query->whereNotIn('id', $usedVocabIds);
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

    private function buildQuestionsPayload($vocabularies, string $sessionType): array
    {
        $payload = [];

        foreach ($vocabularies as $idx => $vocab) {
            $tempKey = 'q_' . $idx;

            $prompt = '';
            $expected = '';
            $pinyinHint = $vocab->pinyin;

            switch ($sessionType) {
                case 'hanzi_meaning':
                    $prompt = $vocab->word;
                    $expected = $vocab->meaning;
                    break;
                case 'meaning_hanzi':
                    $prompt = $vocab->meaning;
                    $expected = $vocab->word;
                    break;
                case 'pinyin_hanzi':
                    $prompt = $vocab->pinyin;
                    $expected = $vocab->word;
                    $pinyinHint = null;
                    break;
                case 'hanzi_pinyin':
                    $prompt = $vocab->word;
                    $expected = $vocab->pinyin;
                    $pinyinHint = null;
                    break;
                case 'tone':
                    $prompt = $vocab->word . ' (' . preg_replace('/[1-4]$/', '', $vocab->pinyin) . ')';
                    $expected = 'Tone ' . $vocab->tone;
                    break;
                case 'radical':
                    $prompt = $vocab->word;
                    $expected = $vocab->radical ? $vocab->radical->character . ' (' . $vocab->radical->meaning . ')' : '';
                    break;
            }

            $baseData = [
                'temp_key'      => $tempKey,
                'vocabulary_id' => $vocab->id,
                'question_index'=> $idx,
                'prompt'        => $prompt,
                'expected'      => $expected,
                'pinyin_hint'   => $pinyinHint,
                'type'          => $vocab->type,
                'pronunciation' => null,
                'session_type'  => $sessionType,
            ];

            $baseData['options'] = $this->generateMcqOptionsPayload($vocab, $sessionType, $expected);

            $payload[] = $baseData;
        }

        return $payload;
    }

    private function generateMcqOptionsPayload($vocab, string $sessionType, string $expected): array
    {
        $options = [['option_text' => $expected, 'is_correct' => true]];

        if ($sessionType === 'tone') {
            $tones = [1, 2, 3, 4, 0];
            $availableTones = array_diff($tones, [$vocab->tone]);
            shuffle($availableTones);
            $distractors = array_slice($availableTones, 0, 3);

            foreach ($distractors as $t) {
                $options[] = [
                    'option_text' => 'Tone ' . $t,
                    'is_correct'  => false,
                ];
            }
        } elseif ($sessionType === 'radical') {
            $distractors = Radical::where('id', '!=', $vocab->radical_id)
                ->inRandomOrder()
                ->limit(3)
                ->get();

            foreach ($distractors as $d) {
                $options[] = [
                    'option_text' => $d->character . ' (' . $d->meaning . ')',
                    'is_correct'  => false,
                ];
            }
        } else {
            $distractors = VocabularyChina::where('id', '!=', $vocab->id)
                ->where('type', $vocab->type)
                ->inRandomOrder()
                ->limit(3)
                ->get();

            if ($distractors->count() < 3) {
                $distractors = VocabularyChina::where('id', '!=', $vocab->id)
                    ->inRandomOrder()
                    ->limit(3)
                    ->get();
            }

            foreach ($distractors as $d) {
                $optionText = '';
                switch ($sessionType) {
                    case 'hanzi_meaning':
                        $optionText = $d->meaning;
                        break;
                    case 'meaning_hanzi':
                    case 'pinyin_hanzi':
                        $optionText = $d->word;
                        break;
                    case 'hanzi_pinyin':
                        $optionText = $d->pinyin;
                        break;
                }
                $options[] = [
                    'option_text' => $optionText,
                    'is_correct'  => false,
                ];
            }
        }

        shuffle($options);

        foreach ($options as $i => &$opt) {
            $opt['temp_index'] = $i;
            $opt['id']         = $i;
        }

        return $options;
    }
}