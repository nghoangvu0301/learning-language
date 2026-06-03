<?php

namespace Tests\Unit\English\Writing;

use App\Services\English\WritingBlankService;
use PHPUnit\Framework\TestCase;

class WritingBlankServiceTest extends TestCase
{
    private WritingBlankService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new WritingBlankService();
    }

    public function test_split_into_segments_returns_empty_array_for_empty_string(): void
    {
        $this->assertSame([], $this->service->splitIntoSegments(''));
        $this->assertSame([], $this->service->splitIntoSegments('   '));
        $this->assertSame([], $this->service->splitIntoSegments('<p></p>'));
    }

    public function test_split_into_segments_splits_by_punctuation(): void
    {
        $text = 'Hello world. How are you? I am fine!';
        $result = $this->service->splitIntoSegments($text);
        $this->assertCount(3, $result);
        $this->assertSame('Hello world.', $result[0]);
        $this->assertSame('How are you?', $result[1]);
        $this->assertSame('I am fine!', $result[2]);
    }

    public function test_split_into_segments_strips_html_tags(): void
    {
        $text = '<p>Hello <b>world</b>.</p><p>Test.</p>';
        $result = $this->service->splitIntoSegments($text);
        $this->assertCount(1, $result);
        $this->assertSame('Hello world.Test.', $result[0]);
    }

    public function test_build_marked_masked_segments_replaces_marked_words(): void
    {
        $segments = ['Hello world.', 'This is a test.'];
        $markedWords = [
            ['word' => 'world', 'meaning' => 'the gioi'],
            ['word' => 'test', 'meaning' => 'bai kiem tra'],
        ];
        $result = $this->service->buildMarkedMaskedSegments($segments, $markedWords);
        $this->assertCount(2, $result);
        $this->assertStringContainsString('___', $result[0]['text']);
        $this->assertStringContainsString('___', $result[1]['text']);
    }

    public function test_build_marked_masked_segments_returns_correct_blanks(): void
    {
        $segments = ['Hello world.'];
        $markedWords = [['word' => 'world', 'meaning' => 'the gioi']];
        $result = $this->service->buildMarkedMaskedSegments($segments, $markedWords);
        $this->assertCount(1, $result[0]['blanks']);
        $this->assertSame(0, $result[0]['blanks'][0]['index']);
        $this->assertSame('world', $result[0]['blanks'][0]['correct_word']);
    }

    public function test_build_marked_masked_segments_skips_missing_words(): void
    {
        $segments = ['Hello world.'];
        $markedWords = [['word' => 'nonexistent', 'meaning' => 'khong co']];
        $result = $this->service->buildMarkedMaskedSegments($segments, $markedWords);
        $this->assertSame('Hello world.', $result[0]['text']);
        $this->assertEmpty($result[0]['blanks']);
    }

    public function test_auto_generate_blanks_creates_blanks(): void
    {
        $segments = ['This is a very long sentence for testing purposes.'];
        $result = $this->service->autoGenerateBlanks($segments);
        $this->assertCount(1, $result);
        $this->assertNotEmpty($result[0]['blanks']);
        $this->assertStringContainsString('___', $result[0]['text']);
    }

    public function test_auto_generate_blanks_skips_short_words(): void
    {
        $segments = ['a an the cat dog'];
        $result = $this->service->autoGenerateBlanks($segments);
        $this->assertEmpty($result[0]['blanks']);
        $this->assertSame('a an the cat dog', $result[0]['text']);
    }

    public function test_count_total_blanks_returns_correct_count(): void
    {
        $segments = [
            ['blanks' => [['index' => 0], ['index' => 1]]],
            ['blanks' => [['index' => 2]]],
        ];
        $this->assertSame(3, $this->service->countTotalBlanks($segments));
    }

    public function test_count_total_blanks_returns_zero_for_no_blanks(): void
    {
        $segments = [['blanks' => []], ['blanks' => []]];
        $this->assertSame(0, $this->service->countTotalBlanks($segments));
    }

    public function test_normalize_masked_content_returns_array_as_is(): void
    {
        $input = [['text' => 'test']];
        $this->assertSame($input, $this->service->normalizeMaskedContent($input));
    }

    public function test_normalize_masked_content_decodes_json_string(): void
    {
        $input = '[{"text": "test"}]';
        $expected = [['text' => 'test']];
        $this->assertSame($expected, $this->service->normalizeMaskedContent($input));
    }

    public function test_normalize_masked_content_returns_empty_for_invalid(): void
    {
        $this->assertSame([], $this->service->normalizeMaskedContent('invalid json'));
        $this->assertSame([], $this->service->normalizeMaskedContent(null));
        $this->assertSame([], $this->service->normalizeMaskedContent(123));
    }

    public function test_build_blank_lookup_creates_index_map(): void
    {
        $segments = [
            ['blanks' => [['index' => 0, 'correct_word' => 'hello']]],
            ['blanks' => [['index' => 1, 'correct_word' => 'world']]],
        ];
        $lookup = $this->service->buildBlankLookup($segments);
        $this->assertCount(2, $lookup);
        $this->assertSame('hello', $lookup[0]['correct_word']);
        $this->assertSame('world', $lookup[1]['correct_word']);
    }

    public function test_pick_random_blank_words_returns_requested_count(): void
    {
        $words = ['one', 'two', 'three', 'four', 'five'];
        $result = $this->service->pickRandomBlankWords($words, 3);
        $this->assertCount(3, $result);
    }

    public function test_pick_random_blank_words_returns_empty_for_empty_input(): void
    {
        $this->assertSame([], $this->service->pickRandomBlankWords([], 3));
    }
}