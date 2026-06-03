<?php

namespace App\Services\English;

use App\Services\GeminiService;
use App\Services\Helpers\GeminiHelper;

class VocabularyExtractService
{
    private GeminiService $geminiService;
    private GeminiHelper $geminiHelper;

    public function __construct(GeminiService $geminiService, GeminiHelper $geminiHelper)
    {
        $this->geminiService = $geminiService;
        $this->geminiHelper = $geminiHelper;
    }

    /**
     * Trích xuất từ vựng từ văn bản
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
Phân tích đoạn văn tiếng Anh sau và trích xuất các từ vựng quan trọng, đáng học.
Không chỉ lấy đúng từ xuất hiện trong đoạn văn. Với mỗi từ/cụm từ quan trọng, hãy xét kỹ word family và các cách dùng liên quan thường gặp:
- Thêm các dạng từ loại phổ biến nếu có thật và hữu ích để học: noun, pron, verb, aux, adj, adv, prep, conj, det, article, interj.
- Với mỗi từ quan trọng, thêm tối đa 5-8 phrasal verb, idiom, phrase/collocation mẫu phổ biến nhất nếu có; ưu tiên cụm xuất hiện trong đoạn văn hoặc liên quan sát nghĩa với ngữ cảnh.
- Không liệt kê toàn bộ cụm có thể có của các từ rất rộng như make, get, take, go, do, have; chỉ chọn những cụm thông dụng, tự nhiên, đáng học nhất.
- Không bịa dạng từ không tồn tại hoặc quá hiếm. Không thêm biến thể chia thì/số nhiều đơn thuần như runs, ran, running, books nếu chúng không phải mục từ riêng đáng học.
- Mỗi dạng liên quan phải là một phần tử riêng trong JSON array, không lồng trong "variants".

Trả về CHÍNH XÁC một JSON array (không có text nào khác bên ngoài), nếu có sẵn một từ tiếng Anh hay cụm từ gồm nhiều từ có nghĩa tiếng Việt kèm theo thì kiểm tra nó đúng không, nếu đúng thì lấy, sai thì sửa, và nếu từ đó có nhiều nghĩa quan trọng thì ghi đủ các nghĩa ngắn gọn trong "meaning". Mỗi phần tử gồm:
- "word": từ tiếng Anh gốc (dạng nguyên thể / danh từ số ít)
- "type": loại từ, CHỈ dùng một trong: noun | pron | verb | aux | adj | adv | prep | conj | det | article | interj | phrasal_verb | idiom | phrase
- "meaning": nghĩa tiếng Việt ngắn gọn

Ví dụ output: [{"word":"decide","type":"verb","meaning":"quyết định"},{"word":"decision","type":"noun","meaning":"sự quyết định"},{"word":"decisive","type":"adj","meaning":"quyết đoán, dứt khoát"},{"word":"decisively","type":"adv","meaning":"một cách dứt khoát"},{"word":"make a decision","type":"phrase","meaning":"đưa ra quyết định"},{"word":"look up","type":"phrasal_verb","meaning":"tra cứu"},{"word":"the","type":"article","meaning":"mạo từ xác định"}]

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
        return $this->normalizeExtractedItems($this->geminiHelper->parseGeminiJson($rawText));
    }

    /**
     * Trích xuất từ vựng từ hình ảnh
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
Hãy nhìn vào hình ảnh này và trích xuất tất cả các từ tiếng Anh quan trọng hoặc đáng học.{$extra}
Không chỉ lấy đúng từ xuất hiện trong ảnh. Với mỗi từ/cụm từ quan trọng, hãy xét kỹ word family và các cách dùng liên quan thường gặp:
- Thêm các dạng từ loại phổ biến nếu có thật và hữu ích để học: noun, pron, verb, aux, adj, adv, prep, conj, det, article, interj.
- Với mỗi từ quan trọng, thêm tối đa 5-8 phrasal verb, idiom, phrase/collocation mẫu phổ biến nhất nếu có; ưu tiên cụm xuất hiện trong ảnh hoặc liên quan sát nghĩa với ngữ cảnh.
- Không liệt kê toàn bộ cụm có thể có của các từ rất rộng như make, get, take, go, do, have; chỉ chọn những cụm thông dụng, tự nhiên, đáng học nhất.
- Không bịa dạng từ không tồn tại hoặc quá hiếm. Không thêm biến thể chia thì/số nhiều đơn thuần như runs, ran, running, books nếu chúng không phải mục từ riêng đáng học.
- Mỗi dạng liên quan phải là một phần tử riêng trong JSON array, không lồng trong "variants".

Trả về CHÍNH XÁC một JSON array (không có text nào khác bên ngoài), mỗi phần tử gồm:
- "word": từ tiếng Anh gốc (dạng nguyên thể / danh từ số ít)
- "type": loại từ, CHỈ dùng một trong: noun | pron | verb | aux | adj | adv | prep | conj | det | article | interj | phrasal_verb | idiom | phrase
- "meaning": nghĩa tiếng Việt ngắn gọn, dễ hiểu

Ví dụ output: [{"word":"beauty","type":"noun","meaning":"vẻ đẹp"},{"word":"beautiful","type":"adj","meaning":"đẹp, xinh đẹp"},{"word":"beautifully","type":"adv","meaning":"một cách đẹp đẽ"},{"word":"look up","type":"phrasal_verb","meaning":"tra cứu"}]
Nếu ảnh không chứa từ tiếng Anh nào, trả về mảng rỗng: []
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
        return $this->normalizeExtractedItems($this->geminiHelper->parseGeminiJson($rawText));
    }

    private function normalizeExtractedItems(array $items): array
    {
        $flat = [];

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $flat[] = $item;

            foreach (['variants', 'related_forms', 'word_family', 'phrases', 'idioms'] as $key) {
                if (!empty($item[$key]) && is_array($item[$key])) {
                    foreach ($item[$key] as $related) {
                        if (is_array($related)) {
                            $flat[] = $related;
                        }
                    }
                }
            }
        }

        $normalized = [];
        $seen = [];

        foreach ($flat as $item) {
            $word = trim((string) ($item['word'] ?? ''));
            $meaning = trim((string) ($item['meaning'] ?? ''));
            $type = trim((string) ($item['type'] ?? 'noun')) ?: 'noun';

            if ($word === '' || $meaning === '') {
                continue;
            }

            $key = mb_strtolower($word) . '|' . mb_strtolower($type);
            if (isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;
            $normalized[] = [
                'word' => $word,
                'type' => $type,
                'meaning' => $meaning,
            ];
        }

        return $normalized;
    }
}
