<?php

namespace App\Services\English;

use App\Models\WritingSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WritingHistoryService
{
    public function history(Request $request): JsonResponse
    {
        $query = WritingSession::query()
            ->where('user_id', Auth::id())
            ->with('topic:id,name')
            ->orderByDesc('created_at');

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        if ($request->filled('topic_id')) {
            $query->where('topic_id', $request->integer('topic_id'));
        }

        $sessions = $query->get()->map(function (WritingSession $session) {
            return [
                'id' => $session->id,
                'type' => $session->type,
                'type_label' => $session->type === 'listening' ? 'From Listening' : 'Free Writing',
                'topic_name' => $session->topic->name ?? 'No topic',
                'score' => $session->score,
                'total_blank' => $session->total_blank,
                'correct_blank' => $session->correct_blank,
                'status' => $session->status,
                'status_label' => $session->status === 'completed' ? 'Completed' : 'In Progress',
                'created_at' => $session->created_at?->format('d/m/Y H:i'),
            ];
        });

        return response()->json(['success' => true, 'sessions' => $sessions]);
    }

    public function clearHistory(Request $request): JsonResponse
    {
        $query = WritingSession::query()->where('user_id', Auth::id());

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        if ($request->filled('topic_id')) {
            $query->where('topic_id', $request->integer('topic_id'));
        }

        $count = $query->delete();

        return response()->json([
            'success' => true,
            'message' => "Deleted {$count} writing session(s)!",
        ]);
    }
}