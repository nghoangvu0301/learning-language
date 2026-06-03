<?php

namespace Tests\Unit\Chinese;

use App\Services\Chinese\VocabularyChinaExtractService;
use App\Services\GeminiService;
use App\Services\Helpers\GeminiHelper;
use PHPUnit\Framework\TestCase;

class VocabularyChinaExtractServiceTest extends TestCase
{
    private GeminiHelper $geminiHelper;
    private VocabularyChinaExtractService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->geminiHelper = new GeminiHelper();
    }

    private function createMockServiceWithResponse(array $responseData): VocabularyChinaExtractService
    {
        $geminiMock = $this->createMock(GeminiService::class);
        $geminiMock->method('callGemini')->willReturn($responseData);
        return new VocabularyChinaExtractService($geminiMock, $this->geminiHelper);
    }

    public function test_extract_from_text_throws_exception_on_empty_text(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Vui lòng nhập văn bản cần phân tích.');

        $service = $this->createMockServiceWithResponse([]);
        $service->extractFromText('');
    }

    public function test_extract_from_text_throws_exception_on_whitespace_text(): void
    {
        $this->expectException(\Exception::class);

        $service = $this->createMockServiceWithResponse([]);
        $service->extractFromText('   ');
    }

    public function test_extract_from_text_returns_normalized_items(): void
    {
        $service = $this->createMockServiceWithResponse([
            'candidates' => [
                ['content' => ['parts' => [['text' => '[{"word":"你好","pinyin":"nǐ hǎo","type":"phrase","meaning":"xin chào"}]']]]]
            ]
        ]);

        $result = $service->extractFromText('你好世界');
        $this->assertCount(1, $result);
        $this->assertEquals('你好', $result[0]['word']);
        $this->assertEquals('nǐ hǎo', $result[0]['pinyin']);
        $this->assertEquals('phrase', $result[0]['type']);
        $this->assertEquals('xin chào', $result[0]['meaning']);
    }

    public function test_extract_from_text_handles_multiple_items(): void
    {
        $service = $this->createMockServiceWithResponse([
            'candidates' => [
                ['content' => ['parts' => [['text' => '[{"word":"我","pinyin":"wǒ","type":"pron","meaning":"tôi"},{"word":"你","pinyin":"nǐ","type":"pron","meaning":"bạn"}]']]]]
            ]
        ]);

        $result = $service->extractFromText('我你');
        $this->assertCount(2, $result);
        $this->assertEquals('我', $result[0]['word']);
        $this->assertEquals('你', $result[1]['word']);
    }

    public function test_extract_from_text_handles_json_in_code_block(): void
    {
        $service = $this->createMockServiceWithResponse([
            'candidates' => [
                ['content' => ['parts' => [['text' => '```json[{"word":"好","pinyin":"hǎo","type":"adj","meaning":"tốt"}]```']]]]
            ]
        ]);

        $result = $service->extractFromText('好');
        $this->assertCount(1, $result);
        $this->assertEquals('好', $result[0]['word']);
    }

    public function test_extract_from_image_splits_data_url(): void
    {
        $base64Data = base64_encode('fake-image-data');
        $dataUrl = 'data:image/png;base64,' . $base64Data;

        $geminiMock = $this->createMock(GeminiService::class);
        $geminiMock->method('callGemini')->willReturnCallback(function(array $payload) use ($base64Data) {
            $this->assertEquals($base64Data, $payload['contents'][0]['parts'][0]['inline_data']['data']);
            $this->assertEquals('image/png', $payload['contents'][0]['parts'][0]['inline_data']['mime_type']);
            return ['candidates' => [['content' => ['parts' => [['text' => '[]']]]]]];
        });

        $service = new VocabularyChinaExtractService($geminiMock, $this->geminiHelper);
        $result = $service->extractFromImage($dataUrl);

        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    public function test_extract_from_image_without_data_url(): void
    {
        $rawBase64 = base64_encode('raw-data');

        $geminiMock = $this->createMock(GeminiService::class);
        $geminiMock->method('callGemini')->willReturnCallback(function(array $payload) use ($rawBase64) {
            $this->assertEquals($rawBase64, $payload['contents'][0]['parts'][0]['inline_data']['data']);
            return ['candidates' => [['content' => ['parts' => [['text' => '[{"word":"书","pinyin":"shū","type":"noun","meaning":"sách"}]']]]]]];
        });

        $service = new VocabularyChinaExtractService($geminiMock, $this->geminiHelper);
        $result = $service->extractFromImage($rawBase64);

        $this->assertCount(1, $result);
        $this->assertEquals('书', $result[0]['word']);
    }

    public function test_extract_from_image_passes_extra_instruction(): void
    {
        $geminiMock = $this->createMock(GeminiService::class);
        $geminiMock->method('callGemini')->willReturnCallback(function(array $payload) {
            $text = $payload['contents'][0]['parts'][1]['text'];
            $this->assertStringContainsString('chỉ lấy danh từ', $text);
            return ['candidates' => [['content' => ['parts' => [['text' => '[]']]]]]];
        });

        $service = new VocabularyChinaExtractService($geminiMock, $this->geminiHelper);
        $result = $service->extractFromImage('data:image/jpeg;base64,AA==', 'image/jpeg', 'chỉ lấy danh từ');

        $this->assertIsArray($result);
    }
}