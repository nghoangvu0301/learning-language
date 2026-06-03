<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminDashboardService;

class AdminStatsController extends Controller
{
    protected AdminDashboardService $dashboardService;

    public function __construct(AdminDashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function overview()
    {
        return response()->json([
            'success' => true,
            'data' => $this->dashboardService->getOverviewStats(),
        ]);
    }

    public function userGrowth()
    {
        return response()->json([
            'success' => true,
            'data' => $this->dashboardService->getUserGrowthData(),
        ]);
    }

    public function activities()
    {
        return response()->json([
            'success' => true,
            'data' => $this->dashboardService->getRecentActivities(20),
        ]);
    }
}