<?php

namespace App\Services\Chinese;

use App\Services\GeminiService;
use App\Services\Helpers\GeminiHelper;

class VocabularyChinaExtractService
{
    private GeminiService $geminiService;
    private GeminiHelper $geminiHelper;

    public function __construct(GeminiService $geminiService, GeminiHelper $geminiHelper)
    {
        $this->geminiService = $geminiService;
        $this->geminiHelper = $geminiHelper;
    }

    /**
     * Trích xuất từ vựng từ văn bản tiếng Trung
     * 
     * @param string $text
     * @return array
     * @throws \Exception
     */
    public function extractFromText(string $text): array
    {
        if (empty(trim($text))) {
            throw new \Exception('Vui lòng nhập văn bản cần phân tích.', 400);
        }

        $prompt = <<<PROMPT
Phân tích đoạn văn tiếng Trung sau và trích xuất các từ vựng/chữ Hán quan trọng, đáng học.
Trả về CHÍNH XÁC một JSON array (không có text nào khác bên ngoài), mỗi phần tử gồm:
- "word": chữ Hán gốc giản thể (hoặc phồn thể tùy theo văn bản)
- "pinyin": phiên âm Pinyin có dấu thanh điệu chuẩn xác (ví dụ: nǐ hǎo, péngyǒu)
- "type": loại từ, CHỈ dùng một trong: noun | pron | verb | aux | adj | adv | numeral | measure | prep | conj | particle | interj | onomat | idiom | phrase
- "meaning": nghĩa tiếng Việt ngắn gọn, chuẩn xác nhất

Ví dụ output: [{"word":"你好","pinyin":"nǐ hǎo","type":"phrase","meaning":"xin chào"},{"word":"学习","pinyin":"xuéxí","type":"verb","meaning":"học, học tập"},{"word":"个","pinyin":"gè","type":"measure","meaning":"lượng từ chung"}]

Đoạn văn cần phân tích:
{$text}
PROMPT;

        $data = $this->geminiService->callGemini([
            'contents' => [
                ['parts' => [['text' => $prompt]]]
            ],
            'generationConfig' => [
                'response_mime_type' => 'application/json',
                'temperature'        => 0.1,
            ],
        ]);

        $rawText = $data['candidates'][0]['content']['parts'][0]['text'] ?? '[]';
        return $this->geminiHelper->parseGeminiJson($rawText);
    }

    /**
     * Trích xuất từ vựng từ hình ảnh tiếng Trung
     * 
     * @param string $base64Image
     * @param string $mimeType
     * @param string $extraInstruction
     * @return array
     * @throws \Exception
     */
    public function extractFromImage(string $base64Image, string $mimeType = 'image/jpeg', string $extraInstruction = ''): array
    {
        // Xử lý base64 image nếu có data URL prefix
        if (str_contains($base64Image, ',')) {
            [$mimeHeader, $base64Image] = explode(',', $base64Image, 2);
            if (preg_match('/data:([^;]+);/', $mimeHeader, $m)) {
                $mimeType = $m[1];
            }
        }

        $extra  = $extraInstruction ? "\nLưu ý thêm: {$extraInstruction}" : '';
        $prompt = <<<PROMPT
Hãy nhìn vào hình ảnh này và trích xuất tất cả các từ vựng/chữ Hán tiếng Trung quan trọng hoặc đáng học.{$extra}
Trả về CHÍNH XÁC một JSON array (không có text nào khác bên ngoài), mỗi phần tử gồm:
- "word": chữ Hán giản thể hoặc phồn thể xuất hiện trong ảnh
- "pinyin": phiên âm Pinyin có dấu thanh điệu chuẩn xác (ví dụ: xuéxí, píngguǒ)
- "type": loại từ, CHỈ dùng một trong: noun | pron | verb | aux | adj | adv | numeral | measure | prep | conj | particle | interj | onomat | idiom | phrase
- "meaning": nghĩa tiếng Việt ngắn gọn, dễ hiểu nhất

Ví dụ output: [{"word":"苹果","pinyin":"píngguǒ","type":"noun","meaning":"quả táo"}]
Nếu ảnh không chứa từ tiếng Trung nào, trả về mảng rỗng: []
PROMPT;

        $data = $this->geminiService->callGemini([
            'contents' => [
                [
                    'parts' => [
                        [
                            'inline_data' => [
                                'mime_type' => $mimeType,
                                'data'      => $base64Image,
                            ]
                        ],
                        ['text' => $prompt],
                    ]
                ]
            ],
            'generationConfig' => [
                'response_mime_type' => 'application/json',
                'temperature'        => 0.1,
            ],
        ]);

        $rawText = $data['candidates'][0]['content']['parts'][0]['text'] ?? '[]';
        return $this->geminiHelper->parseGeminiJson($rawText);
    }
}
