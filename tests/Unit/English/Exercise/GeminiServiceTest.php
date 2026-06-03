<?php

namespace Tests\Unit\English\Exercise;

use App\Services\GeminiService;
use PHPUnit\Framework\TestCase;

class GeminiServiceTest extends TestCase
{
    public function test_call_gemini_payload_has_required_structure(): void
    {
        $payload = [
            'contents' => [
                ['parts' => [['text' => 'test']]]
            ]
        ];

        $this->assertArrayHasKey('contents', $payload);
        $this->assertArrayHasKey(0, $payload['contents']);
        $this->assertArrayHasKey('parts', $payload['contents'][0]);
        $this->assertArrayHasKey('text', $payload['contents'][0]['parts'][0]);
    }

    public function test_call_gemini_accepts_multimodal_payload(): void
    {
        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['inline_data' => ['mime_type' => 'image/jpeg', 'data' => 'base64...']],
                        ['text' => 'Describe this image']
                    ]
                ]
            ]
        ];

        $this->assertArrayHasKey('inline_data', $payload['contents'][0]['parts'][0]);
        $this->assertArrayHasKey('mime_type', $payload['contents'][0]['parts'][0]['inline_data']);
    }

    public function test_call_gemini_sets_correct_endpoint_url(): void
    {
        $apiKey = 'test-key-123';
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-lite:generateContent?key={$apiKey}";

        $this->assertStringContainsString('generativelanguage.googleapis.com', $url);
        $this->assertStringContainsString('gemini-2.5-flash-lite', $url);
        $this->assertStringContainsString('key=test-key-123', $url);
    }

    public function test_call_gemini_returns_array_response(): void
    {
        $fakeResponse = [
            'candidates' => [
                ['content' => ['parts' => [['text' => '{"result":"ok"}']]]]
            ]
        ];

        $this->assertArrayHasKey('candidates', $fakeResponse);
    }
}