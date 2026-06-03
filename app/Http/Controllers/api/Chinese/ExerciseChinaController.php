<?php

namespace App\Http\Controllers\Api\Chinese;

use App\Http\Controllers\Controller;
use App\Http\Requests\Chinese\GenerateExerciseRequest;
use App\Http\Requests\Chinese\SubmitExerciseRequest;
use App\Services\Chinese\ExerciseSessionChinaService;
use App\Services\Chinese\ExerciseHistoryChinaService;
use App\Services\Chinese\ExerciseScoringChinaService;
use Illuminate\Http\Request;

class ExerciseChinaController extends Controller
{
    private ExerciseSessionChinaService $sessionService;
    private ExerciseHistoryChinaService $historyService;
    private ExerciseScoringChinaService $scoringService;

    public function __construct(
        ExerciseSessionChinaService $sessionService,
        ExerciseHistoryChinaService $historyService,
        ExerciseScoringChinaService $scoringService
    ) {
        $this->sessionService = $sessionService;
        $this->historyService = $historyService;
        $this->scoringService = $scoringService;
    }

    /**
     * 🔥 TẠO BÀI TẬP - trả về token + câu hỏi
     */
    public function generate(GenerateExerciseRequest $request)
    {
        return $this->sessionService->generate($request);
    }

    /**
     * 🔥 NỘP BÀI - Ghi DB (Session + Questions + Options + Answers)
     */
    public function submit(SubmitExerciseRequest $request)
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
     * 🔍 XEM CHI TIẾT BÀI LÀM
     */
    public function view(Request $request, $sessionId)
    {
        return $this->historyService->viewSession($request, $sessionId);
    }

    /**
     * 🗑️ XÓA TOÀN BỘ LỊCH SỬ
     */
    public function clearHistory(Request $request)
    {
        return $this->historyService->clearHistory($request);
    }

    /**
     * 📋 LẤY DANH SÁCH CÂU HỎI CỦA SESSION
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
