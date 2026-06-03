<?php

namespace App\Services\Shared;

trait ScoringTrait
{
    /**
     * Chấm điểm MCQ với temp_index (0-3)
     * Dùng chung cho cả Tiếng Anh và Tiếng Trung
     * 
     * @param int $userTempIndex
     * @param array $options
     * @return array
     */
    public function scoreMcqByIndex(int $userTempIndex, array $options): array
    {
        $isCorrect = false;
        $correctText = '';
        
        foreach ($options as $opt) {
            if ($opt['is_correct'] ?? false) {
                $correctText = $opt['option_text'];
            }
            if (($opt['temp_index'] ?? -1) === $userTempIndex && ($opt['is_correct'] ?? false)) {
                $isCorrect = true;
            }
        }
        
        return [
            'is_correct' => $isCorrect,
            'points' => $isCorrect ? 1 : 0,
            'detail' => $isCorrect 
                ? '✅ Chính xác!' 
                : '❌ Sai. Đáp án đúng: ' . $correctText
        ];
    }
}
