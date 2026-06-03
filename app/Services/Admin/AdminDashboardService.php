<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Models\ExerciseSession;
use App\Models\WritingSession;
use App\Models\Vocabulary;
use App\Models\Vocabularychina;
use App\Models\ExerciseSessionChina;
use App\Models\ListeningLesson;
use Illuminate\Support\Facades\DB;

class AdminDashboardService
{
    /**
     * Get overview statistics for the admin dashboard.
     */
    public function getOverviewStats(): array
    {
        return [
            'total_users'        => User::count(),
            'new_users_today'    => User::whereDate('created_at', today())->count(),
            'new_users_week'     => User::where('created_at', '>=', now()->subWeek())->count(),
            'new_users_month'    => User::where('created_at', '>=', now()->subMonth())->count(),
            'admin_count'        => User::role('admin')->count(),
            'student_count'      => User::role('student')->count(),
            'teacher_count'      => User::role('teacher')->count(),
        ];
    }

    /**
     * Get exercise statistics across all modules.
     */
    public function getExerciseStats(): array
    {
        return [
            'english_sessions'   => ExerciseSession::count(),
            'chinese_sessions'   => ExerciseSessionChina::count(),
            'english_today'      => ExerciseSession::whereDate('created_at', today())->count(),
            'chinese_today'      => ExerciseSessionChina::whereDate('created_at', today())->count(),
        ];
    }

    /**
     * Get writing statistics.
     */
    public function getWritingStats(): array
    {
        return [
            'total_sessions'     => WritingSession::count(),
            'today_sessions'     => WritingSession::whereDate('created_at', today())->count(),
            'active_sessions'    => WritingSession::where('status', 'in_progress')->count(),
            'completed_sessions' => WritingSession::where('status', 'completed')->count(),
        ];
    }

    /**
     * Get vocabulary statistics.
     */
    public function getVocabularyStats(): array
    {
        return [
            'english_words'      => Vocabulary::count(),
            'chinese_words'      => Vocabularychina::count(),
            'total_listening'    => ListeningLesson::count(),
        ];
    }

    /**
     * Get recent activities (users joined, exercises done).
     */
    public function getRecentActivities(int $limit = 10): array
    {
        // Recent registrations
        $recentUsers = User::latest()
            ->take($limit)
            ->get()
            ->map(fn($u) => [
                'type'       => 'user_registered',
                'user_name'  => $u->name,
                'user_email' => $u->email,
                'created_at' => $u->created_at,
            ]);

        // Recent exercise completions
        $recentEnglish = ExerciseSession::with('user')
            ->whereNotNull('finished_at')
            ->latest()
            ->take($limit)
            ->get()
            ->map(fn($s) => [
                'type'       => 'exercise_completed',
                'user_name'  => $s->user?->name ?? 'Unknown',
                'module'     => 'English',
                'score'      => $s->score,
                'total'      => $s->total_questions,
                'created_at' => $s->updated_at,
            ]);

        $recentChinese = ExerciseSessionChina::with('user')
            ->whereNotNull('finished_at')
            ->latest()
            ->take($limit)
            ->get()
            ->map(fn($s) => [
                'type'       => 'exercise_completed',
                'user_name'  => $s->user?->name ?? 'Unknown',
                'module'     => 'Chinese',
                'score'      => $s->score,
                'total'      => $s->total_questions,
                'created_at' => $s->updated_at,
            ]);

        // Merge and sort by date
        $activities = collect()
            ->merge($recentUsers)
            ->merge($recentEnglish)
            ->merge($recentChinese)
            ->sortByDesc('created_at')
            ->take($limit)
            ->values()
            ->toArray();

        return $activities;
    }

    /**
     * Get user growth data for charts (last 30 days).
     */
    public function getUserGrowthData(): array
    {
        $data = User::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // Fill missing dates with 0
        $result = [];
        foreach (range(29, 0, -1) as $daysAgo) {
            $date = now()->subDays($daysAgo)->format('Y-m-d');
            $result[] = [
                'date'  => $date,
                'count' => $data[$date] ?? 0,
            ];
        }

        return $result;
    }

    /**
     * Get user list with pagination and search.
     */
    public function searchUsers(string $search = '', string $role = '', string $status = '', int $perPage = 15)
    {
        $query = User::query()->with('roles');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role) {
            $query->role($role);
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query->latest()->paginate($perPage);
    }
}