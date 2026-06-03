<?php

namespace App\Services\Helpers;

class GeminiHelper
{
    /**
     * Parse JSON từ response của Gemini
     * (Dùng chung cho Exercise và Vocabulary)
     * 
     * @param string $rawText
     * @return array
     * @throws \Exception
     */
    public function parseGeminiJson(string $rawText): array
    {
        // Xóa markdown code blocks nếu có
        $clean = preg_replace('/^```(?:json)?\s*/i', '', trim($rawText));
        $clean = preg_replace('/\s*```$/', '', $clean);
        $clean = trim($clean);

        $parsed = json_decode($clean, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('AI trả về JSON không hợp lệ. Raw: ' . substr($clean, 0, 300));
        }

        // Nếu là object có chứa các key phổ biến
        if (is_array($parsed) && !array_is_list($parsed)) {
            foreach (['words', 'vocabulary', 'vocabularies', 'items', 'result', 'data'] as $key) {
                if (isset($parsed[$key]) && is_array($parsed[$key])) {
                    return $parsed[$key];
                }
            }
        }

        if (!is_array($parsed)) {
            throw new \Exception('Kết quả AI không phải mảng JSON.');
        }

        return $parsed;
    }

    /**
     * Chuẩn hóa câu trả lời (dùng cho exercise scoring)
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