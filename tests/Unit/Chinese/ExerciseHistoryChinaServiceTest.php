<?php

namespace Tests\Unit\Chinese;

use App\Services\Chinese\ExerciseHistoryChinaService;
use PHPUnit\Framework\TestCase;

class ExerciseHistoryChinaServiceTest extends TestCase
{
    private ExerciseHistoryChinaService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ExerciseHistoryChinaService();
    }

    public function test_service_uses_correct_chinese_model_classes(): void
    {
        $reflection = new \ReflectionClass($this->service);

        $sessionModel = $reflection->getProperty('sessionModel');
        $sessionModel->setAccessible(true);
        $this->assertEquals('App\Models\ExerciseSessionChina', $sessionModel->getValue($this->service));

        $mcqModel = $reflection->getProperty('mcqOptionModel');
        $mcqModel->setAccessible(true);
        $this->assertEquals('App\Models\ExerciseMcqOptionChina', $mcqModel->getValue($this->service));

        $vocabModel = $reflection->getProperty('vocabularyModel');
        $vocabModel->setAccessible(true);
        $this->assertEquals('App\Models\VocabularyChina', $vocabModel->getValue($this->service));
    }

    public function test_service_uses_correct_default_session_type(): void
    {
        $reflection = new \ReflectionClass($this->service);

        $defaultType = $reflection->getProperty('defaultSessionType');
        $defaultType->setAccessible(true);
        $this->assertEquals('hanzi_meaning', $defaultType->getValue($this->service));
    }

    public function test_service_is_instance_of_base(): void
    {
        $this->assertInstanceOf(
            \App\Services\Shared\BaseExerciseHistoryService::class,
            $this->service
        );
    }

    private function callProtectedMethod(object $obj, string $method, array $args = []): mixed
    {
        $refMethod = new \ReflectionMethod($obj, $method);
        $refMethod->setAccessible(true);
        return $refMethod->invoke($obj, ...$args);
    }

    public function test_build_session_type_result_includes_options(): void
    {
        $snap = [
            'options' => [
                ['option_text' => 'mèo', 'is_correct' => true, 'temp_index' => 0],
                ['option_text' => 'chó', 'is_correct' => false, 'temp_index' => 1],
            ],
        ];

        $session = new \stdClass();
        $session->session_type = 'hanzi_meaning';

        $result = $this->callProtectedMethod($this->service, 'buildSessionTypeResult', [[], $snap, $session]);

        $this->assertArrayHasKey('session_type', $result);
        $this->assertArrayHasKey('options', $result);
        $this->assertEquals('hanzi_meaning', $result['session_type']);
        $this->assertCount(2, $result['options']);
    }

    public function test_build_session_type_result_uses_default_when_session_type_null(): void
    {
        $session = new \stdClass();
        $session->session_type = null;

        $result = $this->callProtectedMethod($this->service, 'buildSessionTypeResult', [[], [], $session]);

        $this->assertEquals('hanzi_meaning', $result['session_type']);
    }

    public function test_build_session_type_result_returns_null_options_when_not_in_snap(): void
    {
        $session = new \stdClass();
        $session->session_type = 'meaning_hanzi';

        $result = $this->callProtectedMethod($this->service, 'buildSessionTypeResult', [[], [], $session]);

        $this->assertNull($result['options']);
    }
}