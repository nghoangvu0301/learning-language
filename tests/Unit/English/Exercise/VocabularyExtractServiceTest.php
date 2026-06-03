<?php

namespace Tests\Unit\English\Exercise;

use App\Services\English\VocabularyExtractService;
use App\Services\GeminiService;
use App\Services\Helpers\GeminiHelper;
use PHPUnit\Framework\TestCase;

class VocabularyExtractServiceTest extends TestCase
{
    private GeminiHelper $geminiHelper;

    protected function setUp(): void
    {
        parent::setUp();
        $this->geminiHelper = new GeminiHelper();
    }

    private function createMockService(array $responseData): VocabularyExtractService
    {
        $geminiMock = $this->createMock(GeminiService::class);
        $geminiMock->method('callGemini')->willReturn($responseData);
        return new VocabularyExtractService($geminiMock, $this->geminiHelper);
    }

    public function test_extract_from_text_throws_exception_on_empty_text(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Vui lòng nhập văn bản cần phân tích.');

        $service = $this->createMockService([]);
        $service->extractFromText('');
    }

    public function test_extract_from_text_throws_exception_on_whitespace_text(): void
    {
        $this->expectException(\Exception::class);

        $service = $this->createMockService([]);
        $service->extractFromText('   ');
    }

    public function test_extract_from_text_returns_normalized_items(): void
    {
        $service = $this->createMockService([
            'candidates' => [
                ['content' => ['parts' => [['text' => '[{"word":"hello","type":"greeting","meaning":"xin chào"}]']]]]
            ]
        ]);

        $result = $service->extractFromText('hello world');
        $this->assertCount(1, $result);
        $this->assertEquals('hello', $result[0]['word']);
    }

    public function test_normalize_removes_duplicates(): void
    {
        $ref = new \ReflectionMethod(VocabularyExtractService::class, 'normalizeExtractedItems');
        $ref->setAccessible(true);

        $service = $this->createMockService([]);
        $items = [
            ['word' => 'hello', 'type' => 'noun', 'meaning' => 'xin chào'],
            ['word' => 'hello', 'type' => 'noun', 'meaning' => 'xin chào'],
        ];
        $result = $ref->invoke($service, $items);
        $this->assertCount(1, $result);
    }

    public function test_normalize_skips_empty_items(): void
    {
        $ref = new \ReflectionMethod(VocabularyExtractService::class, 'normalizeExtractedItems');
        $ref->setAccessible(true);

        $service = $this->createMockService([]);
        $items = [
            ['word' => '', 'type' => 'noun', 'meaning' => ''],
            ['word' => 'valid', 'type' => 'noun', 'meaning' => 'hop le'],
        ];
        $result = $ref->invoke($service, $items);
        $this->assertCount(1, $result);
        $this->assertEquals('valid', $result[0]['word']);
    }

    public function test_normalize_flattens_variants(): void
    {
        $ref = new \ReflectionMethod(VocabularyExtractService::class, 'normalizeExtractedItems');
        $ref->setAccessible(true);

        $service = $this->createMockService([]);
        $items = [
            ['word' => 'beauty', 'type' => 'noun', 'meaning' => 'vẻ đẹp', 'variants' => [
                ['word' => 'beautiful', 'type' => 'adj', 'meaning' => 'đẹp']
            ]]
        ];
        $result = $ref->invoke($service, $items);
        $this->assertCount(2, $result);
    }

    public function test_normalize_handles_non_array_items(): void
    {
        $ref = new \ReflectionMethod(VocabularyExtractService::class, 'normalizeExtractedItems');
        $ref->setAccessible(true);

        $service = $this->createMockService([]);
        $items = ['string', 123, null, ['word' => 'valid', 'type' => 'noun', 'meaning' => 'ok']];
        $result = $ref->invoke($service, $items);
        $this->assertCount(1, $result);
    }

    public function test_extract_from_text_handles_json_in_code_block(): void
    {
        $service = $this->createMockService([
            'candidates' => [
                ['content' => ['parts' => [['text' => '```json[{"word":"test","type":"noun","meaning":"kiểm tra"}]```']]]]
            ]
        ]);

        $result = $service->extractFromText('test');
        $this->assertCount(1, $result);
    }
}