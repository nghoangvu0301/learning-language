<?php

namespace App\Http\Controllers;

class VocabularyController extends Controller
{
    public function index()
    {
        return view('vocabulary.index');
    }
}