<?php

namespace Tests\Unit\English\Exercise;

use App\Services\Shared\ScoringTrait;
use PHPUnit\Framework\TestCase;

class ScoringTraitTest extends TestCase
{
    private $usingScoring;

    protected function setUp(): void
    {
        parent::setUp();
        $this->usingScoring = new class {
            use ScoringTrait;
        };
    }

    public function test_scoreMcqByIndex_returns_correct_for_valid_option(): void
    {
        $options = [
            ['option_text' => 'dog', 'is_correct' => false, 'temp_index' => 0],
            ['option_text' => 'cat', 'is_correct' => true, 'temp_index' => 1],
            ['option_text' => 'bird', 'is_correct' => false, 'temp_index' => 2],
            ['option_text' => 'fish', 'is_correct' => false, 'temp_index' => 3],
        ];

        $result = $this->usingScoring->scoreMcqByIndex(1, $options);

        $this->assertTrue($result['is_correct']);
        $this->assertEquals(1, $result['points']);
        $this->assertStringContainsString('✅', $result['detail']);
    }

    public function test_scoreMcqByIndex_returns_incorrect_for_wrong_option(): void
    {
        $options = [
            ['option_text' => 'dog', 'is_correct' => false, 'temp_index' => 0],
            ['option_text' => 'cat', 'is_correct' => true, 'temp_index' => 1],
        ];

        $result = $this->usingScoring->scoreMcqByIndex(0, $options);

        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
        $this->assertStringContainsString('cat', $result['detail']);
    }

    public function test_scoreMcqByIndex_handles_invalid_index(): void
    {
        $options = [
            ['option_text' => 'dog', 'is_correct' => false, 'temp_index' => 0],
            ['option_text' => 'cat', 'is_correct' => true, 'temp_index' => 1],
        ];

        $result = $this->usingScoring->scoreMcqByIndex(99, $options);

        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
    }

    public function test_scoreMcqByIndex_handles_missing_temp_index(): void
    {
        $options = [
            ['option_text' => 'dog', 'is_correct' => false],
            ['option_text' => 'cat', 'is_correct' => true],
        ];

        $result = $this->usingScoring->scoreMcqByIndex(0, $options);

        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
    }

    public function test_scoreMcqByIndex_handles_no_correct_option(): void
    {
        $options = [
            ['option_text' => 'dog', 'is_correct' => false, 'temp_index' => 0],
            ['option_text' => 'cat', 'is_correct' => false, 'temp_index' => 1],
        ];

        $result = $this->usingScoring->scoreMcqByIndex(1, $options);

        $this->assertFalse($result['is_correct']);
        $this->assertEquals(0, $result['points']);
    }
}