<?php

namespace Tests\Unit\Helpers;

use App\Services\Helpers\AnswerHelper;
use PHPUnit\Framework\TestCase;

class AnswerHelperTest extends TestCase
{
    private AnswerHelper $helper;

    protected function setUp(): void
    {
        parent::setUp();
        $this->helper = new AnswerHelper();
    }

    public function test_normalize_answer_trims_whitespace(): void
    {
        $this->assertSame('hello', $this->helper->normalizeAnswer('  hello  '));
    }

    public function test_normalize_answer_collapses_multiple_spaces(): void
    {
        $this->assertSame('hello world', $this->helper->normalizeAnswer('hello   world'));
    }

    public function test_normalize_answer_lowercases(): void
    {
        $this->assertSame('hello world', $this->helper->normalizeAnswer('Hello World'));
    }

    public function test_normalize_answer_handles_unicode(): void
    {
        $this->assertSame('xin chào', $this->helper->normalizeAnswer('Xin Chào'));
    }

    public function test_normalize_answer_empty_string(): void
    {
        $this->assertSame('', $this->helper->normalizeAnswer(''));
    }

    public function test_normalize_answer_mixed_whitespace(): void
    {
        $this->assertSame('a b c', $this->helper->normalizeAnswer("  a   b   c  "));
    }
}