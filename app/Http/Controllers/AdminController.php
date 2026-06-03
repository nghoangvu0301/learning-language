<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Dùng stub trước, sau khi có User model thật thì thay bằng User::count()
        $stats = [
            'total_users'     => 0,
            'new_users_today' => 0,
            'admin_count'     => 0,
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function users()
    {
        return view('admin.users.index');
    }

    public function content()
    {
        return view('admin.content');
    }

    public function stats()
    {
        $stats = [
            'total_users'     => 0,
            'new_users_today' => 0,
            'new_users_week'  => 0,
            'new_users_month' => 0,
        ];

        return view('admin.stats', compact('stats'));
    }
}