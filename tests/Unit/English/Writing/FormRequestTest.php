<?php

namespace Tests\Unit\English\Writing;

use App\Http\Requests\Writing\StartWritingRequest;
use App\Http\Requests\Writing\StartFreeWritingRequest;
use App\Http\Requests\Writing\SubmitWritingRequest;
use App\Http\Requests\Writing\ClearHistoryRequest;
use PHPUnit\Framework\TestCase;

class FormRequestTest extends TestCase
{
    public function test_start_writing_request_authorize_returns_true(): void
    {
        $request = new StartWritingRequest();
        $this->assertTrue($request->authorize());
    }

    public function test_start_writing_request_has_correct_rules(): void
    {
        $request = new StartWritingRequest();
        $rules = $request->rules();
        $this->assertArrayHasKey('lesson_id', $rules);
    }

    public function test_start_free_writing_request_authorize_returns_true(): void
    {
        $request = new StartFreeWritingRequest();
        $this->assertTrue($request->authorize());
    }

    public function test_start_free_writing_request_has_correct_rules(): void
    {
        $request = new StartFreeWritingRequest();
        $rules = $request->rules();
        $this->assertArrayHasKey('text', $rules);
    }

    public function test_submit_writing_request_authorize_returns_true(): void
    {
        $request = new SubmitWritingRequest();
        $this->assertTrue($request->authorize());
    }

    public function test_submit_writing_request_has_correct_rules(): void
    {
        $request = new SubmitWritingRequest();
        $rules = $request->rules();
        $this->assertArrayHasKey('session_id', $rules);
    }

    public function test_clear_history_request_authorize_returns_true(): void
    {
        $request = new ClearHistoryRequest();
        $this->assertTrue($request->authorize());
    }

    public function test_clear_history_request_has_correct_rules(): void
    {
        $request = new ClearHistoryRequest();
        $rules = $request->rules();
        $this->assertArrayHasKey('type', $rules);
    }
}