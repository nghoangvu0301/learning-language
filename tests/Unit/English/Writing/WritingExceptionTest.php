<?php

namespace Tests\Unit\English\Writing;

use App\Exceptions\Writing\WritingNotFoundException;
use App\Exceptions\Writing\WritingForbiddenException;
use App\Exceptions\Writing\WritingCreationException;
use App\Exceptions\Writing\WritingSubmissionException;
use App\Exceptions\Writing\WritingHistoryException;
use PHPUnit\Framework\TestCase;

class WritingExceptionTest extends TestCase
{
    public function test_writing_not_found_exception(): void
    {
        $e = new WritingNotFoundException();
        $this->assertInstanceOf(\App\Exceptions\Writing\WritingException::class, $e);
        $this->assertEquals(404, $e->getStatusCode());
        $this->assertStringContainsString('Không tìm thấy', $e->getMessage());
    }

    public function test_writing_not_found_with_custom_message(): void
    {
        $e = new WritingNotFoundException('Custom message');
        $this->assertStringContainsString('Custom message', $e->getMessage());
    }

    public function test_writing_forbidden_exception(): void
    {
        $e = new WritingForbiddenException();
        $this->assertInstanceOf(\App\Exceptions\Writing\WritingException::class, $e);
    }

    public function test_writing_forbidden_custom_message(): void
    {
        $e = new WritingForbiddenException('Access denied');
        $this->assertStringContainsString('Access denied', $e->getMessage());
    }

    public function test_writing_creation_exception(): void
    {
        $e = new WritingCreationException();
        $this->assertInstanceOf(\App\Exceptions\Writing\WritingException::class, $e);
    }

    public function test_writing_submission_exception(): void
    {
        $e = new WritingSubmissionException();
        $this->assertInstanceOf(\App\Exceptions\Writing\WritingException::class, $e);
    }

    public function test_writing_submission_with_previous(): void
    {
        $previous = new \Exception('DB error');
        $e = new WritingSubmissionException('Submit failed', $previous);
        $this->assertSame($previous, $e->getPrevious());
    }

    public function test_writing_history_exception(): void
    {
        $e = new WritingHistoryException();
        $this->assertInstanceOf(\App\Exceptions\Writing\WritingException::class, $e);
    }

    public function test_exception_can_set_context(): void
    {
        $e = new WritingNotFoundException('Test context');
        $this->assertSame(404, $e->getStatusCode());
    }
}