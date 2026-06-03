<?php

namespace App\Services\Helpers;

class AnswerHelper
{
    /**
     * Chuẩn hóa câu trả lời
     * 
     * @param string $s
     * @return string
     */
    public function normalizeAnswer(string $s): string
    {
        $s = trim($s);
        $s = preg_replace('/\s+/u', ' ', $s);
        return mb_strtolower($s);
    }
}