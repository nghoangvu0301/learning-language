<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class AppController extends Controller
{
    /**
     * Language selection page.
     */
    public function index()
    {
        return view('app.index');
    }

    /**
     * English learning page.
     */
    public function english()
    {
        session(['locale' => 'en']);
        return view('vocabulary.index');
    }

    /**
     * Chinese learning page.
     */
    public function chinese()
    {
        session(['locale' => 'zh']);
        return view('chinese.index');
    }

    /**
     * User profile page.
     */
    public function profile()
    {
        $user = Auth::user();
        return view('app.profile', compact('user'));
    }
}