<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vocabulary;
use App\Models\Vocabularychina;
use App\Models\ListeningLesson;
use App\Models\ExerciseSession;
use App\Models\ExerciseSessionChina;

class ContentController extends Controller
{
    public function index()
    {
        $englishWords = Vocabulary::count();
        $chineseWords = Vocabularychina::count();
        $listeningLessons = ListeningLesson::count();
        $totalEnglishExercises = ExerciseSession::count();
        $totalChineseExercises = ExerciseSessionChina::count();

        return view('admin.content.index', compact(
            'englishWords', 'chineseWords', 'listeningLessons',
            'totalEnglishExercises', 'totalChineseExercises'
        ));
    }
}