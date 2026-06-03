<?php

namespace App\Services\English;

use App\Services\GeminiService;
use App\Services\Helpers\GeminiHelper;
use App\Services\Shared\ScoringTrait;
use Illuminate\Support\Facades\Log;

class ExerciseScoringService
{
    use ScoringTrait;

    private GeminiHelper $geminiHelper;
    private GeminiService $geminiService;

    public function __construct(GeminiHelper $geminiHelper, GeminiService $geminiService)
    {
        $this->geminiHelper = $geminiHelper;
        $this->geminiService = $geminiService;
    }

    /**
     * Chấm điểm kiểu A - so sánh đơn giản
     * 
     * @param string $user
     * @param string $expected
     * @return array
     */
    public function scoreA(string $user, string $expected): array
    {
        $u = $this->geminiHelper->normalizeAnswer($user);
        $e = $this->geminiHelper->normalizeAnswer($expected);

        if ($u === '' || $e === '') {
            return ['is_correct' => false, 'points' => 0, 'detail' => 'empty'];
        }

        $alternatives = preg_split('/[,;\n]+/u', $expected);
        $alternatives = array_map(fn($x) => $this->geminiHelper->normalizeAnswer($x ?? ''), $alternatives);
        $alternatives = array_filter($alternatives, fn($x) => $x !== '');

        $isCorrect = in_array($u, $alternatives, true) || $u === $e;

        return [
            'is_correct' => $isCorrect,
            'points' => $isCorrect ? 1 : 0,
            'detail' => $isCorrect ? '✅ Chính xác!' : '❌ Sai. Đáp án đúng: ' . $expected
        ];
    }

    /**
     * Chấm điểm bằng AI Gemini có giải thích
     * 
     * @param string $user
     * @param string $expected
     * @param string $promptQuestion
     * @param string $vocabWord
     * @return array
     */
    public function scoreCWithGemini(string $user, string $expected, string $promptQuestion, string $vocabWord): array
    {
        $normalizedUser = $this->geminiHelper->normalizeAnswer($user);
        $normalizedExpected = $this->geminiHelper->normalizeAnswer($expected);
        
        if ($normalizedUser === $normalizedExpected) {
            return [
                'is_correct' => true,
                'points' => 1,
                'detail' => '✅ Chính xác tuyệt đối!'
            ];
        }

        // Tối ưu hóa: kiểm tra so khớp chính xác trước với các đáp án thay thế
        $exactResult = $this->scoreA($user, $expected);
        if ($exactResult['is_correct']) {
            return [
                'is_correct' => true,
                'points' => 1,
                'detail' => '✅ Chính xác!'
            ];
        }
        
        $systemPrompt = "Bạn là giáo viên tiếng Anh thân thiện. Hãy chấm bài và giải thích NGẮN GỌN.

Thông tin:
- Từ vựng cần học: '{$vocabWord}'
- Câu hỏi: '{$promptQuestion}'
- Đáp án đúng: '{$expected}'
- Học sinh trả lời: '{$user}'

QUY TẮC CHẤM ĐIỂM:
1. ĐÚNG nếu cùng nghĩa (ví dụ: 'chó' = 'con chó', 'chó con')
2. ĐÚNG nếu lỗi chính tả nhẹ (thiếu dấu, sai 1-2 chữ cái)
3. ĐÚNG nếu viết hoa/thường không quan trọng
4. SAI nếu khác nghĩa hoàn toàn (ví dụ: 'chó' vs 'mèo')
5. SAI nếu sai quá nhiều

Hãy trả về CHÍNH XÁC một JSON object với cấu trúc:
{\"result\": \"DUNG\" hoặc \"SAI\", \"explain\": \"lời giải thích ngắn gọn, thân thiện\"}

Ví dụ:
- {\"result\": \"DUNG\", \"explain\": \"Đúng rồi! 'con chó' cũng chính là chó, chỉ thêm từ phụ thôi.\"}
- {\"result\": \"SAI\", \"explain\": \"Chưa đúng. 'cat' là mèo, trong khi đáp án là 'chó'. Hãy thử lại!\"}

CHỈ TRẢ VỀ JSON, KHÔNG CÓ TEXT KHÁC NGOÀI JSON.";

        try {
            $data = $this->geminiService->callGemini([
                'contents' => [
                    ['parts' => [['text' => $systemPrompt]]]
                ],
                'generationConfig' => [
                    'temperature' => 0.2,
                    'maxOutputTokens' => 150,
                    'response_mime_type' => 'application/json',
                ],
            ]);

            $result = $data['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
            $result = trim($result);
            
            \Log::info('Gemini scoring with explanation', [
                'user_answer' => $user,
                'expected' => $expected,
                'raw_result' => $result
            ]);
            
            $parsed = json_decode($result, true);
            
            if (json_last_error() === JSON_ERROR_NONE && isset($parsed['result'])) {
                $resultText = $parsed['result'];
                $explanation = $parsed['explain'] ?? '';
                $resultUpper = strtoupper($resultText);
                
                $isCorrect = strpos($resultUpper, 'DUNG') !== false || 
                             strpos($resultUpper, 'ĐÚNG') !== false ||
                             strpos($resultUpper, 'CORRECT') !== false;
                
                $detail = $explanation ?: ($isCorrect ? '✅ Đúng!' : '❌ Sai!');
                if ($isCorrect && strpos($detail, '✅') === false) {
                    $detail = '✅ ' . $detail;
                } elseif (!$isCorrect && strpos($detail, '❌') === false) {
                    $detail = '❌ ' . $detail;
                }
                
                return [
                    'is_correct' => $isCorrect,
                    'points' => $isCorrect ? 1 : 0,
                    'detail' => $detail
                ];
            }
            
            \Log::warning('Invalid JSON from Gemini, falling back to scoreA', ['result' => $result]);
            return $this->scoreA($user, $expected);
            
        } catch (\Exception $e) {
            \Log::error('Gemini scoring error: ' . $e->getMessage());
            return $this->scoreA($user, $expected);
        }
    }
    
}
