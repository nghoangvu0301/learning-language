<?php

namespace App\Http\Controllers\Api\English;

use App\Http\Controllers\Controller;
use App\Services\English\ExerciseSessionService;
use App\Services\English\ExerciseHistoryService;
use App\Services\English\ExerciseScoringService;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    private ExerciseSessionService $sessionService;
    private ExerciseHistoryService $historyService;
    private ExerciseScoringService $scoringService;

    public function __construct(
        ExerciseSessionService $sessionService,
        ExerciseHistoryService $historyService,
        ExerciseScoringService $scoringService
    ) {
        $this->sessionService = $sessionService;
        $this->historyService = $historyService;
        $this->scoringService = $scoringService;
    }

    /**
     * 🔥 TẠO BÀI TẬP - KHÔNG GHI DB, trả về token + câu hỏi
     */
    public function generate(Request $request)
    {
        return $this->sessionService->generate($request);
    }

    /**
     * 🔥 NỘP BÀI - LẦN ĐẦU GHI DB (Session + Questions + Options + Answers)
     * endpoint: POST /api/exercises/submit
     */
    public function submit(Request $request)
    {
        return $this->sessionService->submitAll($request, $this->scoringService);
    }

    /**
     * 📜 LỊCH SỬ LÀM BÀI (chỉ hiển thị bài đã hoàn thành)
     */
    public function history(Request $request)
    {
        return $this->historyService->getHistory($request);
    }

    /**
     * 🔍 XEM CHI TIẾT BÀI LÀM (đã hoàn thành)
     */
    public function view(Request $request, $sessionId)
    {
        return $this->historyService->viewSession($request, $sessionId);
    }

    /**
     * 🗑️ XÓA TOÀN BỘ LỊCH SỬ (chỉ xóa bài đã hoàn thành)
     */
    public function clearHistory(Request $request)
    {
        return $this->historyService->clearHistory($request);
    }

    /**
     * 📋 LẤY DANH SÁCH CÂU HỎI CỦA SESSION (dùng cho xem chi tiết)
     */
    public function getSessionQuestions($sessionId)
    {
        return $this->sessionService->getSessionQuestions($sessionId);
    }

    /**
     * 🔄 LẤY DANH SÁCH PHIÊN BẢN LÀM LẠI
     */
    public function getVersions($sessionId)
    {
        return $this->historyService->getVersions($sessionId);
    }
}

