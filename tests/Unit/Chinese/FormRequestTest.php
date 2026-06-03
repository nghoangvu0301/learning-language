<?php

namespace Tests\Unit\Chinese;

use App\Http\Requests\Chinese\GenerateExerciseRequest;
use App\Http\Requests\Chinese\SubmitExerciseRequest;
use PHPUnit\Framework\TestCase;

class FormRequestTest extends TestCase
{
    // ─── GenerateExerciseRequest ───────────────────────────────────────────────

    public function test_generate_request_authorize_returns_true(): void
    {
        $request = new GenerateExerciseRequest();
        $this->assertTrue($request->authorize());
    }

    public function test_generate_request_has_required_rules(): void
    {
        $request = new GenerateExerciseRequest();
        $rules = $request->rules();

        $this->assertArrayHasKey('session_type', $rules);
        $this->assertArrayHasKey('redo_session_id', $rules);
        $this->assertArrayHasKey('scoring_mode', $rules);
        $this->assertArrayHasKey('count', $rules);
    }

    public function test_generate_request_session_type_validation(): void
    {
        $request = new GenerateExerciseRequest();
        $rules = $request->rules();

        $this->assertStringContainsString('in:hanzi_meaning,meaning_hanzi,pinyin_hanzi,hanzi_pinyin,tone,radical', $rules['session_type']);
    }

    public function test_generate_request_redo_session_exists_rule(): void
    {
        $request = new GenerateExerciseRequest();
        $rules = $request->rules();

        $this->assertStringContainsString('exists:exercise_sessions_china,id', $rules['redo_session_id']);
    }

    public function test_generate_request_count_min_max(): void
    {
        $request = new GenerateExerciseRequest();
        $rules = $request->rules();

        $this->assertStringContainsString('min:1', $rules['count']);
        $this->assertStringContainsString('max:100', $rules['count']);
    }

    public function test_generate_request_scoring_mode_in(): void
    {
        $request = new GenerateExerciseRequest();
        $rules = $request->rules();

        $this->assertStringContainsString('in:mcq,fill', $rules['scoring_mode']);
    }

    public function test_generate_request_has_messages(): void
    {
        $request = new GenerateExerciseRequest();
        $messages = $request->messages();

        $this->assertArrayHasKey('session_type.required', $messages);
        $this->assertArrayHasKey('session_type.in', $messages);
        $this->assertArrayHasKey('redo_session_id.exists', $messages);
    }

    // ─── SubmitExerciseRequest ─────────────────────────────────────────────────

    public function test_submit_request_authorize_returns_true(): void
    {
        $request = new SubmitExerciseRequest();
        $this->assertTrue($request->authorize());
    }

    public function test_submit_request_has_required_rules(): void
    {
        $request = new SubmitExerciseRequest();
        $rules = $request->rules();

        $this->assertArrayHasKey('token', $rules);
        $this->assertArrayHasKey('answers', $rules);
        $this->assertArrayHasKey('answers.*', $rules);
    }

    public function test_submit_request_token_is_required_string(): void
    {
        $request = new SubmitExerciseRequest();
        $rules = $request->rules();

        $this->assertStringContainsString('required', $rules['token']);
        $this->assertStringContainsString('string', $rules['token']);
    }

    public function test_submit_request_answers_is_required_array(): void
    {
        $request = new SubmitExerciseRequest();
        $rules = $request->rules();

        $this->assertStringContainsString('required', $rules['answers']);
        $this->assertStringContainsString('array', $rules['answers']);
    }

    public function test_submit_request_answers_star_is_required(): void
    {
        $request = new SubmitExerciseRequest();
        $rules = $request->rules();

        $this->assertStringContainsString('required', $rules['answers.*']);
    }

    public function test_submit_request_has_messages(): void
    {
        $request = new SubmitExerciseRequest();
        $messages = $request->messages();

        $this->assertArrayHasKey('token.required', $messages);
        $this->assertArrayHasKey('answers.required', $messages);
        $this->assertArrayHasKey('answers.array', $messages);
    }
}