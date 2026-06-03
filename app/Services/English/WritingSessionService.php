<?php

namespace App\Services\English;

use App\Exceptions\Writing\WritingForbiddenException;
use App\Models\ListeningLesson;
use App\Models\ListeningTopic;
use App\Models\WritingSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WritingSessionService
{
    public function __construct(private readonly WritingBlankService $blankService)
    {
    }

    public function getLessons(Request $request): JsonResponse
    {
        $query = ListeningLesson::query()
            ->where('user_id', Auth::id())
            ->with('topic:id,name')
            ->orderByDesc('created_at');

        if ($request->filled('topic_id')) {
            $query->where('topic_id', $request->integer('topic_id'));
        }

        $lessons = $query->get()->map(function (ListeningLesson $lesson) {
            return [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'topic_name' => $lesson->topic->name ?? 'No topic',
                'word_count' => $lesson->wordMeanings()->count(),
                'content_preview' => $lesson->content,
                'created_at' => $lesson->created_at?->format('d/m/Y H:i'),
            ];
        });

        return response()->json(['success' => true, 'lessons' => $lessons]);
    }

    public function getTopics(): JsonResponse
    {
        $topics = ListeningTopic::query()
            ->where('user_id', Auth::id())
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json(['success' => true, 'topics' => $topics]);
    }

    public function start(Request $request): JsonResponse
    {
        $lesson = ListeningLesson::with('wordMeanings')->findOrFail($request->integer('lesson_id'));

        if ((int) $lesson->user_id !== (int) Auth::id()) {
            throw new WritingForbiddenException();
        }

        $content = (string) $lesson->content;
        $segments = $this->blankService->splitIntoSegments($content);

        $markedWords = $lesson->wordMeanings->map(function ($word) {
            return [
                'word' => trim((string) $word->word),
                'meaning' => trim((string) ($word->user_meaning ?? '')),
            ];
        })->filter(fn (array $word) => $word['word'] !== '')->values()->all();

        $maskedSegments = $this->blankService->buildMarkedMaskedSegments($segments, $markedWords);
        $totalBlank = $this->blankService->countTotalBlanks($maskedSegments);

        if ($totalBlank === 0) {
            $maskedSegments = array_map(fn ($segment) => [
                'text' => $segment,
                'original' => $segment,
                'blanks' => [],
            ], $segments);
        }

        $session = WritingSession::create([
            'user_id' => Auth::id(),
            'type' => 'listening',
            'listening_lesson_id' => $lesson->id,
            'topic_id' => $lesson->topic_id,
            'original_content' => $content,
            'masked_content' => $maskedSegments,
            'total_blank' => $totalBlank,
            'status' => 'in_progress',
        ]);

        return response()->json([
            'success' => true,
            'session' => [
                'id' => $session->id,
                'segments' => $maskedSegments,
                'total_segments' => count($maskedSegments),
                'total_blank' => $totalBlank,
            ],
        ]);
    }

    public function startFree(Request $request): JsonResponse
    {
        $content = trim((string) $request->input('text'));
        $segments = $this->blankService->splitIntoSegments($content);
        $maskedSegments = $this->blankService->autoGenerateBlanks($segments);
        $totalBlank = $this->blankService->countTotalBlanks($maskedSegments);

        $session = WritingSession::create([
            'user_id' => Auth::id(),
            'type' => 'free',
            'topic_id' => $request->input('topic_id'),
            'original_content' => $content,
            'masked_content' => $maskedSegments,
            'total_blank' => $totalBlank,
            'status' => 'in_progress',
        ]);

        return response()->json([
            'success' => true,
            'session' => [
                'id' => $session->id,
                'segments' => $maskedSegments,
                'total_segments' => count($maskedSegments),
                'total_blank' => $totalBlank,
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $session = WritingSession::query()
            ->with(['answers', 'topic:id,name'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'session' => [
                'id' => $session->id,
                'type' => $session->type,
                'type_label' => $session->type === 'listening' ? 'From Listening' : 'Free Writing',
                'topic_name' => $session->topic->name ?? 'No topic',
                'original_content' => $session->original_content,
                'masked_content' => $session->masked_content,
                'score' => $session->score,
                'total_blank' => $session->total_blank,
                'correct_blank' => $session->correct_blank,
                'status' => $session->status,
                'created_at' => $session->created_at?->format('d/m/Y H:i'),
                'answers' => $session->answers->map(function ($answer) {
                    return [
                        'segment_index' => $answer->segment_index,
                        'blank_index' => $answer->blank_index,
                        'correct_word' => $answer->correct_word,
                        'user_word' => $answer->user_word,
                        'is_correct' => (bool) $answer->is_correct,
                    ];
                })->values(),
            ],
        ]);
    }
}