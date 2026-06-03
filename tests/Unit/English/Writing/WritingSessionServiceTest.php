<?php

namespace Tests\Unit\English\Writing;

use App\Services\English\WritingBlankService;
use App\Services\English\WritingSessionService;
use PHPUnit\Framework\TestCase;

class WritingSessionServiceTest extends TestCase
{
    private WritingBlankService $blankService;
    private WritingSessionService $sessionService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->blankService = new WritingBlankService();
        $this->sessionService = new WritingSessionService($this->blankService);
    }

    public function test_split_into_segments_basic(): void
    {
        $result = $this->blankService->splitIntoSegments('Hello world. How are you?');
        $this->assertCount(2, $result);
        $this->assertSame('Hello world.', $result[0]);
        $this->assertSame('How are you?', $result[1]);
    }

    public function test_split_into_segments_strips_html(): void
    {
        $result = $this->blankService->splitIntoSegments('<p>Test.</p>');
        $this->assertCount(1, $result);
        $this->assertSame('Test.', $result[0]);
    }

    public function test_build_masked_segments_marks_words(): void
    {
        $segments = ['Hello world.'];
        $markedWords = [['word' => 'world', 'meaning' => 'thế giới']];
        $result = $this->blankService->buildMarkedMaskedSegments($segments, $markedWords);

        $this->assertStringContainsString('___', $result[0]['text']);
        $this->assertSame('world', $result[0]['blanks'][0]['correct_word']);
        $this->assertSame('thế giới', $result[0]['blanks'][0]['meaning']);
    }

    public function test_build_masked_segments_skips_unmarked(): void
    {
        $segments = ['Hello world.'];
        $markedWords = [['word' => 'nonexistent', 'meaning' => '']];
        $result = $this->blankService->buildMarkedMaskedSegments($segments, $markedWords);

        $this->assertSame('Hello world.', $result[0]['text']);
        $this->assertEmpty($result[0]['blanks']);
    }

    public function test_count_total_blanks(): void
    {
        $segments = [
            ['blanks' => [['index' => 0], ['index' => 1]]],
            ['blanks' => [['index' => 2]]],
        ];
        $this->assertSame(3, $this->blankService->countTotalBlanks($segments));
    }

    public function test_auto_generate_creates_meaningful_blanks(): void
    {
        $segments = ['The quick brown fox jumps over the lazy dog.'];
        $result = $this->blankService->autoGenerateBlanks($segments);

        $this->assertCount(1, $result);
        $this->assertNotEmpty($result[0]['blanks']);
        foreach ($result[0]['blanks'] as $blank) {
            $this->assertGreaterThan(3, strlen($blank['correct_word']));
        }
    }

    public function test_normalize_masked_content_preserves_array(): void
    {
        $input = [['text' => 'test', 'blanks' => []]];
        $this->assertSame($input, $this->blankService->normalizeMaskedContent($input));
    }

    public function test_normalize_masked_content_decodes_valid_json(): void
    {
        $json = '[{"text":"Hello ___","blanks":[{"index":0,"correct_word":"world"}]}]';
        $result = $this->blankService->normalizeMaskedContent($json);
        $this->assertCount(1, $result);
        $this->assertSame('Hello ___', $result[0]['text']);
    }

    public function test_build_blank_lookup_creates_index_map(): void
    {
        $segments = [
            ['blanks' => [['index' => 0, 'correct_word' => 'hello']]],
            ['blanks' => [['index' => 1, 'correct_word' => 'world']]],
        ];
        $lookup = $this->blankService->buildBlankLookup($segments);
        $this->assertCount(2, $lookup);
        $this->assertSame('hello', $lookup[0]['correct_word']);
    }
}