<?php

namespace Tests\Unit\English\Exercise;

use App\Services\English\ExerciseScoringService;
use App\Services\GeminiService;
use App\Services\Helpers\GeminiHelper;
use Tests\TestCase;

class ExerciseScoringServiceTest extends TestCase
{
    private GeminiHelper $geminiHelper;
    private ExerciseScoringService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->geminiHelper = new GeminiHelper();

        $geminiMock = $this->createMock(GeminiService::class);
        $geminiMock->method('callGemini')->willReturn([
            'candidates' => [
                ['content' => ['parts' => [['text' => '{"result": "DUNG", "explain": "Chinh xac" }']]]]
            ]
        ]);

        $this->service = new ExerciseScoringService($this->geminiHelper, $geminiMock);
    }

    // ─── scoreA ───────────────────────────────────────────────────────────────

    public function test_scoreA_returns_correct_exact_match(): void
    {
        $result = $this->service->scoreA('hello', 'hello');
        $this->assertTrue($result['is_correct']);
        $this->assertEquals(1, $result['points']);
    }

    public function test_scoreA_returns_correct_with_alternative_answers(): void
    {
        $result = $this->service->scoreA('cat', 'cat,kitty');
        $this->assertTrue($result['is_correct']);
        $this->assertEquals(1, $result['points']);
    }

    public function test_scoreA_returns_incorrect_wrong_answer(): void
    {
        $result = $this->service->scoreA('wrong', 'correct');
        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
    }

    public function test_scoreA_returns_incorrect_empty_input(): void
    {
        $result = $this->service->scoreA('', 'hello');
        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
        $this->assertStringContainsString('empty', $result['detail']);
    }

    public function test_scoreA_trims_whitespace(): void
    {
        $result = $this->service->scoreA('  hello  ', 'hello');
        $this->assertTrue($result['is_correct']);
    }

    public function test_scoreA_handles_unicode_normalization(): void
    {
        $result = $this->service->scoreA('Xin Chào', 'xin chào');
        $this->assertTrue($result['is_correct']);
    }

    public function test_scoreCWithGemini_returns_correct_exact_match(): void
    {
        $result = $this->service->scoreCWithGemini('hello', 'hello', 'greeting', 'hello');
        $this->assertTrue($result['is_correct']);
        $this->assertEquals(1, $result['points']);
        $this->assertStringContainsString('✅', $result['detail']);
    }

    public function test_scoreCWithGemini_falls_back_to_scoreA_on_api_error(): void
    {
        $geminiMock = $this->createMock(GeminiService::class);
        $geminiMock->method('callGemini')->willThrowException(new \Exception('API Error'));

        $service = new ExerciseScoringService($this->geminiHelper, $geminiMock);
        $result = $service->scoreCWithGemini('wrong', 'correct', 'prompt', 'vocab');

        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
    }

    public function test_scoreCWithGemini_falls_back_to_scoreA_on_invalid_json(): void
    {
        $geminiMock = $this->createMock(GeminiService::class);
        $geminiMock->method('callGemini')->willReturn([
            'candidates' => [
                ['content' => ['parts' => [['text' => 'not json at all']]]]
            ]
        ]);

        $service = new ExerciseScoringService($this->geminiHelper, $geminiMock);
        $result = $service->scoreCWithGemini('wrong', 'correct', 'prompt', 'vocab');

        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
    }

    public function test_scoreCWithGemini_parses_gemini_response(): void
    {
        $result = $this->service->scoreCWithGemini('hello', 'hello', 'greeting', 'hello');
        $this->assertTrue($result['is_correct']);
    }

    public function test_scoreCWithGemini_parses_wrong_gemini_response(): void
    {
        $geminiMock = $this->createMock(GeminiService::class);
        $geminiMock->method('callGemini')->willReturn([
            'candidates' => [
                ['content' => ['parts' => [['text' => '{"result": "SAI", "explain": "Sai roi" }']]]]
            ]
        ]);

        $service = new ExerciseScoringService($this->geminiHelper, $geminiMock);
        $result = $service->scoreCWithGemini('wrong', 'correct', 'prompt', 'vocab');

        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
    }
}