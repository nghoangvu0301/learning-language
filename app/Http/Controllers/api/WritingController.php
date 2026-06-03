<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Writing\ClearHistoryRequest;
use App\Http\Requests\Writing\StartFreeWritingRequest;
use App\Http\Requests\Writing\StartWritingRequest;
use App\Http\Requests\Writing\SubmitWritingRequest;
use App\Services\English\WritingHistoryService;
use App\Services\English\WritingSessionService;
use App\Services\English\WritingSubmissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WritingController extends Controller
{
    public function __construct(
        private readonly WritingSessionService    $sessionService,
        private readonly WritingSubmissionService $submissionService,
        private readonly WritingHistoryService    $historyService,
    ) {
    }

    public function lessons(Request $request): JsonResponse
    {
        return $this->sessionService->getLessons($request);
    }

    public function topics(): JsonResponse
    {
        return $this->sessionService->getTopics();
    }

    public function start(StartWritingRequest $request): JsonResponse
    {
        return $this->sessionService->start($request);
    }

    public function startFree(StartFreeWritingRequest $request): JsonResponse
    {
        return $this->sessionService->startFree($request);
    }

    public function submit(SubmitWritingRequest $request): JsonResponse
    {
        return $this->submissionService->submit($request);
    }

    public function history(Request $request): JsonResponse
    {
        return $this->historyService->history($request);
    }

    public function show(int $id): JsonResponse
    {
        return $this->sessionService->show($id);
    }

    public function clearHistory(ClearHistoryRequest $request): JsonResponse
    {
        return $this->historyService->clearHistory($request);
    }
}