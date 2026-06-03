<?php

namespace Tests\Unit\Chinese;

use App\Services\Chinese\ExerciseScoringChinaService;
use App\Services\GeminiService;
use App\Services\Helpers\GeminiHelper;
use Tests\TestCase;

class ExerciseScoringChinaServiceTest extends TestCase
{
    private GeminiHelper $geminiHelper;
    private ExerciseScoringChinaService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->geminiHelper = new GeminiHelper();

        /** @var GeminiService|\PHPUnit\Framework\MockObject\MockObject */
        $geminiService = $this->createMock(GeminiService::class);
        $geminiService->method('callGemini')->willReturn([
            'candidates' => [
                ['content' => ['parts' => [['text' => '{"result": "DUNG", "explain": "Cùng nghĩa" }']]]]
            ]
        ]);

        $this->service = new ExerciseScoringChinaService($this->geminiHelper, $geminiService);
    }

    // ─── scoreFill: Exact match ────────────────────────────────────────────────

    public function test_score_fill_exact_match_hanzi_meaning(): void
    {
        $question = $this->createMock(\App\Models\ExerciseQuestionChina::class);
        $result = $this->service->scoreFill('xin chào', 'xin chào', 'hanzi_meaning', $question, false);

        $this->assertTrue($result['is_correct']);
        $this->assertEquals(1, $result['points']);
    }

    public function test_score_fill_exact_match_pinyin_hanzi(): void
    {
        $result = $this->service->scoreFill('你好', '你好', 'pinyin_hanzi', null, false);

        $this->assertTrue($result['is_correct']);
        $this->assertEquals(1, $result['points']);
    }

    public function test_score_fill_incorrect_wrong_answer(): void
    {
        $result = $this->service->scoreFill('sai rồi', 'đáp án đúng', 'hanzi_pinyin', null, false);

        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
    }

    public function test_score_fill_empty_input(): void
    {
        $result = $this->service->scoreFill('', 'đáp án', 'hanzi_meaning', null, false);

        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
        $this->assertStringContainsString('empty', $result['detail']);
    }

    public function test_score_fill_alternative_answers_separated_by_comma(): void
    {
        $result = $this->service->scoreFill('mèo', 'mèo,con mèo', 'hanzi_meaning', null, false);

        $this->assertTrue($result['is_correct']);
        $this->assertEquals(1, $result['points']);
    }

    public function test_score_fill_alternative_answers_separated_by_semicolon(): void
    {
        $result = $this->service->scoreFill('con chó', 'chó;con chó', 'hanzi_meaning', null, false);

        $this->assertTrue($result['is_correct']);
        $this->assertEquals(1, $result['points']);
    }

    // ─── scoreFill: AI scoring ─────────────────────────────────────────────────

    public function test_score_fill_with_gemini_returns_correct(): void
    {
        $question = $this->createMock(\App\Models\ExerciseQuestionChina::class);
        $question->method('__get')->with('prompt')->willReturn('你好');

        $result = $this->service->scoreFill('xin chào', 'xin chào', 'hanzi_meaning', $question, true);

        $this->assertTrue($result['is_correct']);
        $this->assertEquals(1, $result['points']);
    }

    public function test_score_fill_falls_back_to_exact_on_api_error(): void
    {
        $question = $this->createMock(\App\Models\ExerciseQuestionChina::class);
        $question->method('__get')->with('prompt')->willReturn('你好');

        $geminiMock = $this->createMock(GeminiService::class);
        $geminiMock->method('callGemini')->willThrowException(new \Exception('API Error'));

        $service = new ExerciseScoringChinaService($this->geminiHelper, $geminiMock);
        $result = $service->scoreFill('wrong', 'đúng', 'hanzi_meaning', $question, true);

        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
    }

    // ─── scoreMcqByIndex (from ScoringTrait) ───────────────────────────────────

    public function test_score_mcq_by_index_correct(): void
    {
        $options = [
            ['option_text' => 'sai', 'is_correct' => false, 'temp_index' => 0],
            ['option_text' => 'đúng', 'is_correct' => true, 'temp_index' => 1],
            ['option_text' => 'sai 2', 'is_correct' => false, 'temp_index' => 2],
        ];

        $result = $this->service->scoreMcqByIndex(1, $options);

        $this->assertTrue($result['is_correct']);
        $this->assertEquals(1, $result['points']);
    }

    public function test_score_mcq_by_index_incorrect(): void
    {
        $options = [
            ['option_text' => 'sai', 'is_correct' => false, 'temp_index' => 0],
            ['option_text' => 'đúng', 'is_correct' => true, 'temp_index' => 1],
        ];

        $result = $this->service->scoreMcqByIndex(0, $options);

        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
        $this->assertStringContainsString('đúng', $result['detail']);
    }

    public function test_score_mcq_by_index_invalid_index(): void
    {
        $options = [
            ['option_text' => 'sai', 'is_correct' => false, 'temp_index' => 0],
            ['option_text' => 'đúng', 'is_correct' => true, 'temp_index' => 1],
        ];

        $result = $this->service->scoreMcqByIndex(99, $options);

        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
    }

    public function test_score_mcq_by_index_no_correct_option(): void
    {
        $options = [
            ['option_text' => 'a', 'is_correct' => false, 'temp_index' => 0],
            ['option_text' => 'b', 'is_correct' => false, 'temp_index' => 1],
        ];

        $result = $this->service->scoreMcqByIndex(0, $options);

        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
    }

    public function test_score_mcq_by_index_missing_temp_index(): void
    {
        $options = [
            ['option_text' => 'sai', 'is_correct' => false],
            ['option_text' => 'đúng', 'is_correct' => true],
        ];

        $result = $this->service->scoreMcqByIndex(0, $options);

        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
    }
}