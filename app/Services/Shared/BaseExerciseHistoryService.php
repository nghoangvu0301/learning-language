<?php

namespace App\Services\Shared;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Base class cho ExerciseHistoryService.
 * Chứa tất cả logic lịch sử dùng chung giữa English và Chinese.
 * Các subclass chỉ cần khai báo đúng Model Session, McqOption, Vocabulary.
 */
abstract class BaseExerciseHistoryService
{
    // ─── Subclass phải override các thuộc tính này ────────────────────────────

    /** FQCN của Model ExerciseSession (English hoặc Chinese) */
    protected string $sessionModel;

    /** FQCN của Model ExerciseMcqOption (English hoặc Chinese) */
    protected string $mcqOptionModel;

    /** FQCN của Model Vocabulary (English hoặc Chinese) */
    protected string $vocabularyModel;

    /** Session type mặc định khi không có giá trị (vd: 'fill' hoặc 'hanzi_meaning') */
    protected string $defaultSessionType = 'fill';

    // ─── API Methods ──────────────────────────────────────────────────────────

    /**
     * Lấy lịch sử luyện tập (CHỈ CỦA USER HIỆN TẠI VÀ ĐÃ HOÀN THÀNH)
     */
    public function getHistory(Request $request)
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Vui lòng đăng nhập'], 401);
        }

        $sessions = ($this->sessionModel)::query()
            ->where('user_id', $userId)
            ->whereNotNull('finished_at')
            ->whereNull('parent_session_id')
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->map(fn($s) => [
                'id'              => $s->id,
                'direction'       => $s->direction,
                'scoring_mode'    => $s->scoring_mode,
                'session_type'    => $s->session_type ?? $this->defaultSessionType,
                'started_at'      => $s->started_at,
                'finished_at'     => $s->finished_at,
                'total_questions' => $s->total_questions,
                'correct_count'   => $s->correct_count,
                'score_points'    => $s->score_points,
                'has_versions'    => ($this->sessionModel)::where('parent_session_id', $s->id)->exists(),
            ]);

        return response()->json($sessions);
    }

    /**
     * Lấy danh sách các phiên bản làm lại của một session
     */
    public function getVersions($sessionId)
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Vui lòng đăng nhập'], 401);
        }

        $versions = ($this->sessionModel)::query()
            ->where(function ($q) use ($sessionId) {
                $q->where('id', $sessionId)
                  ->orWhere('parent_session_id', $sessionId);
            })
            ->where('user_id', $userId)
            ->orderBy('version', 'asc')
            ->get()
            ->map(fn($s) => [
                'id'              => $s->id,
                'version'         => $s->version,
                'is_original'     => is_null($s->parent_session_id),
                'started_at'      => $s->started_at,
                'finished_at'     => $s->finished_at,
                'total_questions' => $s->total_questions,
                'correct_count'   => $s->correct_count,
                'score_points'    => $s->score_points,
            ]);

        return response()->json($versions);
    }

    /**
     * Xem chi tiết bài làm (CHỈ CỦA USER HIỆN TẠI)
     */
    public function viewSession(Request $request, int $sessionId)
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Vui lòng đăng nhập'], 401);
        }

        $session = ($this->sessionModel)::where('id', $sessionId)
            ->where('user_id', $userId)
            ->first();

        if (!$session) {
            return response()->json(['message' => 'Không tìm thấy session'], 404);
        }

        $snapshot = $session->snapshot_questions ?? [];
        usort($snapshot, fn($a, $b) => $a['question_index'] <=> $b['question_index']);

        $items = collect($snapshot)->map(function ($snap) use ($session) {
            $userAnswer = $snap['user_answer'] ?? null;

            $result = [
                'question_index' => $snap['question_index'] ?? 0,
                'prompt'         => $snap['prompt'] ?? '',
                'expected'       => $snap['expected'] ?? '',
                'type'           => $snap['type'] ?? null,
                'pronunciation'  => $snap['pronunciation'] ?? null,
                'answer'         => $userAnswer !== null ? [
                    'user_answer' => $userAnswer,
                    'is_correct'  => $snap['is_correct'] ?? null,
                    'points'      => $snap['points'] ?? null,
                ] : null,
            ];

            // Xử lý session_type riêng cho từng ngôn ngữ
            $result = $this->buildSessionTypeResult($result, $snap, $session);

            return $result;
        });

        return response()->json([
            'session' => [
                'id'              => $session->id,
                'direction'       => $session->direction,
                'scoring_mode'    => $session->scoring_mode,
                'session_type'    => $session->session_type ?? $this->defaultSessionType,
                'started_at'      => $session->started_at,
                'finished_at'     => $session->finished_at,
                'total_questions' => $session->total_questions,
                'correct_count'   => $session->correct_count,
                'score_points'    => $session->score_points,
            ],
            'items'   => $items,
        ]);
    }

    /**
     * Xóa toàn bộ lịch sử (CHỈ CỦA USER HIỆN TẠI VÀ ĐÃ HOÀN THÀNH)
     */
    public function clearHistory(Request $request)
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Vui lòng đăng nhập'], 401);
        }

        $sessionType = $request->input('session_type', 'all');

        $query = ($this->sessionModel)::query()
            ->where('user_id', $userId)
            ->whereNotNull('finished_at');

        if ($sessionType !== 'all') {
            $query->where('session_type', $sessionType);
        }

        $sessions     = $query->get();
        $deletedCount = 0;

        foreach ($sessions as $session) {
            foreach ($session->questions as $q) {
                ($this->mcqOptionModel)::where('question_id', $q->id)->delete();
                if ($q->answer) {
                    $q->answer()->delete();
                }
            }
            $session->questions()->delete();
            $session->delete();
            $deletedCount++;
        }

        $totalWords = ($this->vocabularyModel)::where(function ($q) use ($userId) {
            $q->where('user_id', $userId)->orWhere('is_public', 1);
        })->count();

        $typeText = match ($sessionType) {
            'fill'          => 'điền từ ',
            'mcq'           => 'trắc nghiệm ',
            'hanzi_meaning' => 'Hán tự → Nghĩa ',
            'meaning_hanzi' => 'Nghĩa → Hán tự ',
            'pinyin_hanzi'  => 'Pinyin → Hán tự ',
            'hanzi_pinyin'  => 'Hán tự → Pinyin ',
            'tone'          => 'Thanh điệu ',
            'radical'       => 'Bộ thủ ',
            default         => '',
        };

        return response()->json([
            'message'       => "Đã xóa {$deletedCount} lịch sử luyện tập {$typeText}thành công! Bạn có thể bắt đầu học lại từ đầu với {$totalWords} từ vựng.",
            'deleted_count' => $deletedCount,
            'total_words'   => $totalWords,
        ]);
    }

    // ─── Hook để subclass override nếu cần ───────────────────────────────────

    /**
     * Xây dựng kết quả session_type và options cho từng câu hỏi.
     * Subclass có thể override để thêm logic riêng.
     */
    protected function buildSessionTypeResult(array $result, array $snap, $session): array
    {
        if ($session->session_type === 'mcq') {
            $result['options']      = $snap['options'] ?? null;
            $result['session_type'] = 'mcq';
        } else {
            $result['session_type'] = 'fill';
        }

        return $result;
    }
}
