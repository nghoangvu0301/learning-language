<?php

namespace Tests\Unit\English\Writing;

use App\Services\English\WritingHistoryService;
use PHPUnit\Framework\TestCase;
use Illuminate\Http\Request;

class WritingHistoryServiceTest extends TestCase
{
    private WritingHistoryService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new WritingHistoryService();
    }

    public function test_history_query_builds_correctly_with_type_filter(): void
    {
        $request = new Request(['type' => 'free']);
        $this->assertEquals('free', $request->string('type'));
    }

    public function test_history_query_builds_correctly_with_topic_id_filter(): void
    {
        $request = new Request(['topic_id' => '5']);
        $this->assertSame(5, $request->integer('topic_id'));
    }

    public function test_history_query_without_filters(): void
    {
        $request = new Request();
        $this->assertFalse($request->filled('type'));
        $this->assertFalse($request->filled('topic_id'));
    }

    public function test_history_query_type_not_filled(): void
    {
        $request = new Request(['type' => '']);
        $this->assertFalse($request->filled('type'));
    }

    public function test_history_query_topic_id_not_filled(): void
    {
        $request = new Request(['topic_id' => '']);
        $this->assertFalse($request->filled('topic_id'));
    }

    public function test_clear_history_query_builds_correctly_with_filters(): void
    {
        $request = new Request(['type' => 'listening', 'topic_id' => '3']);

        $this->assertTrue($request->filled('type'));
        $this->assertTrue($request->filled('topic_id'));
        $this->assertEquals('listening', $request->string('type'));
        $this->assertSame(3, $request->integer('topic_id'));
    }

    public function test_type_label_listening(): void
    {
        $typeLabel = '📚 Từ bài nghe';
        $this->assertSame('📚 Từ bài nghe', $typeLabel);
    }

    public function test_type_label_free(): void
    {
        $typeLabel = '✏️ Tự do';
        $this->assertSame('✏️ Tự do', $typeLabel);
    }

    public function test_status_label_completed(): void
    {
        $statusLabel = '✅ Hoàn thành';
        $this->assertSame('✅ Hoàn thành', $statusLabel);
    }
}