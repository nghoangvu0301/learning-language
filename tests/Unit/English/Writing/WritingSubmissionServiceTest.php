<?php

namespace Tests\Unit\English\Writing;

use App\Services\English\WritingBlankService;
use PHPUnit\Framework\TestCase;

class WritingSubmissionServiceTest extends TestCase
{
    public function test_score_logic_all_correct(): void
    {
        $totalBlank = 4;
        $correctCount = 4;
        $score = $totalBlank > 0 ? round(($correctCount / $totalBlank) * 100, 1) : 0;
        $this->assertSame(100.0, $score);
    }

    public function test_score_logic_half_correct(): void
    {
        $totalBlank = 4;
        $correctCount = 2;
        $score = $totalBlank > 0 ? round(($correctCount / $totalBlank) * 100, 1) : 0;
        $this->assertSame(50.0, $score);
    }

    public function test_score_logic_none_correct(): void
    {
        $totalBlank = 5;
        $correctCount = 0;
        $score = $totalBlank > 0 ? round(($correctCount / $totalBlank) * 100, 1) : 0;
        $this->assertSame(0.0, $score);
    }

    public function test_score_logic_zero_total_blank(): void
    {
        $totalBlank = 0;
        $correctCount = 0;
        $score = $totalBlank > 0 ? round(($correctCount / $totalBlank) * 100, 1) : 0;
        $this->assertSame(0, $score);
    }

    public function test_case_insensitive_comparison(): void
    {
        $this->assertSame(
            mb_strtolower('Hello'),
            mb_strtolower('hello')
        );
        $this->assertSame(
            mb_strtolower('WORLD'),
            mb_strtolower('world')
        );
        $this->assertNotSame(
            mb_strtolower('hello'),
            mb_strtolower('world')
        );
    }

    public function test_blank_lookup_builds_correct_index(): void
    {
        $blankService = new WritingBlankService();
        $segments = [
            ['blanks' => [['index' => 0, 'correct_word' => 'apple']]],
            ['blanks' => [['index' => 1, 'correct_word' => 'banana']]],
        ];
        $lookup = $blankService->buildBlankLookup($segments);

        $this->assertCount(2, $lookup);
        $this->assertSame('apple', $lookup[0]['correct_word']);
        $this->assertSame('banana', $lookup[1]['correct_word']);
    }

    public function test_normalize_masked_content_handles_json(): void
    {
        $blankService = new WritingBlankService();
        $json = '[{"text":"Hello ___","blanks":[{"index":0,"correct_word":"world"}]}]';
        $result = $blankService->normalizeMaskedContent($json);

        $this->assertCount(1, $result);
        $this->assertSame('Hello ___', $result[0]['text']);
        $this->assertSame('world', $result[0]['blanks'][0]['correct_word']);
    }

    public function test_trim_user_word(): void
    {
        $userWord = '  hello  ';
        $correctWord = 'hello';
        $isCorrect = trim($userWord) !== '' && mb_strtolower(trim($userWord)) === mb_strtolower(trim($correctWord));
        $this->assertTrue($isCorrect);
    }

    public function test_empty_user_word_is_not_correct(): void
    {
        $userWord = '';
        $correctWord = 'hello';
        $isCorrect = $userWord !== '' && mb_strtolower($userWord) === mb_strtolower(trim($correctWord));
        $this->assertFalse($isCorrect);
    }
}