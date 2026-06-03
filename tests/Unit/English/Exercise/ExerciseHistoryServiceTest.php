<?php

namespace Tests\Unit\English\Exercise;

use App\Services\English\ExerciseHistoryService;
use PHPUnit\Framework\TestCase;

class ExerciseHistoryServiceTest extends TestCase
{
    private ExerciseHistoryService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ExerciseHistoryService();
    }

    public function test_service_uses_correct_model_classes(): void
    {
        $reflection = new \ReflectionClass($this->service);

        $sessionModel = $reflection->getProperty('sessionModel');
        $sessionModel->setAccessible(true);
        $this->assertEquals('App\Models\ExerciseSession', $sessionModel->getValue($this->service));

        $mcqModel = $reflection->getProperty('mcqOptionModel');
        $mcqModel->setAccessible(true);
        $this->assertEquals('App\Models\ExerciseMcqOption', $mcqModel->getValue($this->service));

        $vocabModel = $reflection->getProperty('vocabularyModel');
        $vocabModel->setAccessible(true);
        $this->assertEquals('App\Models\Vocabulary', $vocabModel->getValue($this->service));
    }

    public function test_service_uses_default_session_type_fill(): void
    {
        $reflection = new \ReflectionClass($this->service);

        $defaultType = $reflection->getProperty('defaultSessionType');
        $defaultType->setAccessible(true);
        $this->assertEquals('fill', $defaultType->getValue($this->service));
    }

    public function test_service_is_instance_of_base(): void
    {
        $this->assertInstanceOf(
            \App\Services\Shared\BaseExerciseHistoryService::class,
            $this->service
        );
    }
}