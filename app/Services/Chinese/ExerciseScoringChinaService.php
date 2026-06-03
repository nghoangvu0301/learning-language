<?php

namespace App\Services\Chinese;

use App\Services\GeminiService;
use App\Services\Helpers\GeminiHelper;
use App\Services\Shared\ScoringTrait;
use Illuminate\Support\Facades\Log;

class ExerciseScoringChinaService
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
     * Chấm điểm kiểu Điền từ (Fill)
     * 
     * @param string $userAnswer
     * @param string $expected
     * @param string $sessionType
     * @param \App\Models\ExerciseQuestionChina $question
     * @return array
     */
    public function scoreFill(string $userAnswer, string $expected, string $sessionType, $question, bool $useAi = true): array
    {
        // 1. Đối với dạng Hán tự -> Nghĩa (chấm Nghĩa Tiếng Việt)
        // Nếu userAi = true, dùng AI để chấm độ tương đồng ngữ nghĩa giống như Tiếng Anh
        if ($sessionType === 'hanzi_meaning' && $useAi) {
            return $this->scoreWithGemini($userAnswer, $expected, $question->prompt, $question->prompt);
        }

        // 2. Đối với các dạng khác (hoặc khi tắt AI)
        // Chấm chính xác (bỏ qua khoảng trắng và viết hoa/thường)
        return $this->scoreExact($userAnswer, $expected);
    }

    /**
     * Chấm điểm chính xác (Exact match)
     */
    private function scoreExact(string $user, string $expected): array
    {
        $u = $this->geminiHelper->normalizeAnswer($user);
        $e = $this->geminiHelper->normalizeAnswer($expected);

        // Bỏ qua tất cả khoảng trắng đối với tiếng Trung / Pinyin
        $u = str_replace(' ', '', $u);
        $e = str_replace(' ', '', $e);

        if ($u === '' || $e === '') {
            return ['is_correct' => false, 'points' => 0, 'detail' => 'empty'];
        }

        // Cho phép nhiều đáp án cách nhau bằng dấu phẩy
        $alternatives = preg_split('/[,;\n]+/u', $expected);
        $alternatives = array_map(function($x) {
            $normalized = $this->geminiHelper->normalizeAnswer($x ?? '');
            return str_replace(' ', '', $normalized);
        }, $alternatives);
        $alternatives = array_filter($alternatives, fn($x) => $x !== '');

        $isCorrect = in_array($u, $alternatives, true) || $u === $e;

        return [
            'is_correct' => $isCorrect,
            'points' => $isCorrect ? 1 : 0,
            'detail' => $isCorrect ? '✅ Chính xác!' : '❌ Sai. Đáp án đúng: ' . $expected
        ];
    }

    /**
     * Chấm điểm bằng AI Gemini có giải thích (Dành cho Nghĩa Tiếng Việt)
     */
    private function scoreWithGemini(string $user, string $expected, string $promptQuestion, string $vocabWord): array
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
        $exactResult = $this->scoreExact($user, $expected);
        if ($exactResult['is_correct']) {
            return [
                'is_correct' => true,
                'points' => 1,
                'detail' => '✅ Chính xác!'
            ];
        }
        
        $systemPrompt = "Bạn là giáo viên tiếng Trung thân thiện. Hãy chấm bài kiểm tra nghĩa của từ và giải thích NGẮN GỌN.

Thông tin:
- Từ vựng (Hán tự): '{$vocabWord}'
- Đáp án đúng (Nghĩa Tiếng Việt): '{$expected}'
- Học sinh trả lời: '{$user}'

QUY TẮC CHẤM ĐIỂM:
1. ĐÚNG nếu cùng nghĩa (ví dụ: 'xin chào' = 'chào bạn')
2. ĐÚNG nếu lỗi chính tả nhẹ (thiếu dấu, sai 1-2 chữ cái)
3. SAI nếu khác nghĩa hoàn toàn
4. SAI nếu sai quá nhiều

Hãy trả về CHÍNH XÁC một JSON object với cấu trúc:
{\"result\": \"DUNG\" hoặc \"SAI\", \"explain\": \"lời giải thích ngắn gọn, thân thiện bằng tiếng Việt\"}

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
            
            Log::info('Gemini scoring with explanation (Chinese)', [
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
            
            Log::warning('Invalid JSON from Gemini, falling back to scoreExact (Chinese)', ['result' => $result]);
            return $this->scoreExact($user, $expected);
            
        } catch (\Exception $e) {
            Log::error('Gemini scoring error (Chinese): ' . $e->getMessage());
            return $this->scoreExact($user, $expected);
        }
    }
}
