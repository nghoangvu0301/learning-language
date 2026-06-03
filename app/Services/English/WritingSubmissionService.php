<?php

namespace App\Services\English;

use App\Exceptions\Writing\WritingForbiddenException;
use App\Exceptions\Writing\WritingSubmissionException;
use App\Models\WritingAnswer;
use App\Models\WritingSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WritingSubmissionService
{
    public function __construct(private readonly WritingBlankService $blankService)
    {
    }

    public function submit(Request $request): JsonResponse
    {
        $session = WritingSession::with('answers')->findOrFail($request->integer('session_id'));

        if ((int) $session->user_id !== (int) Auth::id()) {
            throw new WritingForbiddenException();
        }

        $segments = $this->blankService->normalizeMaskedContent($session->masked_content);
        $allBlanks = $this->blankService->buildBlankLookup($segments);

        $answers = $request->input('answers', []);
        $correctCount = 0;
        $detailAnswers = [];

        DB::beginTransaction();
        try {
            $session->answers()->delete();

            foreach ($answers as $answer) {
                $segmentIndex = (int) ($answer['segment_index'] ?? 0);
                $blankIndex = (int) ($answer['blank_index'] ?? 0);
                $userWord = trim((string) ($answer['user_word'] ?? ''));

                $correctWord = $allBlanks[$blankIndex]['correct_word'] ?? '';
                $isCorrect = $userWord !== '' && mb_strtolower($userWord) === mb_strtolower(trim((string) $correctWord));

                WritingAnswer::create([
                    'writing_session_id' => $session->id,
                    'segment_index' => $segmentIndex,
                    'blank_index' => $blankIndex,
                    'correct_word' => $correctWord,
                    'user_word' => $userWord,
                    'is_correct' => $isCorrect,
                ]);

                if ($isCorrect) {
                    $correctCount++;
                }

                $detailAnswers[] = [
                    'segment_index' => $segmentIndex,
                    'blank_index' => $blankIndex,
                    'correct_word' => $correctWord,
                    'user_word' => $userWord,
                    'is_correct' => $isCorrect,
                ];
            }

            $totalBlank = max(0, (int) $session->total_blank);
            $score = $totalBlank > 0 ? round(($correctCount / $totalBlank) * 100, 1) : 0;

            $session->update([
                'user_answer' => $answers,
                'result' => $detailAnswers,
                'score' => $score,
                'correct_blank' => $correctCount,
                'status' => 'completed',
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'session_id' => $session->id,
                'score' => $score,
                'total_blank' => $totalBlank,
                'correct_blank' => $correctCount,
                'detail' => $detailAnswers,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new WritingSubmissionException(previous: $e);
        }
    }
}