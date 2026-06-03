<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminDashboardService;

class AdminController extends Controller
{
    public function __construct(
        protected AdminDashboardService $dashboardService
    ) {
    }

    public function dashboard()
    {
        $stats = $this->dashboardService->getOverviewStats();
        $exerciseStats = $this->dashboardService->getExerciseStats();
        $writingStats = $this->dashboardService->getWritingStats();
        $vocabStats = $this->dashboardService->getVocabularyStats();
        $recentActivities = $this->dashboardService->getRecentActivities(8);

        return view('admin.dashboard', compact(
            'stats', 'exerciseStats', 'writingStats', 'vocabStats', 'recentActivities'
        ));
    }

    public function stats()
    {
        $overviewStats = $this->dashboardService->getOverviewStats();
        $exerciseStats = $this->dashboardService->getExerciseStats();
        $writingStats = $this->dashboardService->getWritingStats();
        $vocabStats = $this->dashboardService->getVocabularyStats();
        $growthData = $this->dashboardService->getUserGrowthData();

        return view('admin.stats', compact(
            'overviewStats', 'exerciseStats', 'writingStats', 'vocabStats', 'growthData'
        ));
    }
}