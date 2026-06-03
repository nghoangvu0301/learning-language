<?php

namespace App\Services\Chinese;

use App\Models\ExerciseSessionChina;
use App\Models\ExerciseMcqOptionChina;
use App\Models\VocabularyChina;
use App\Services\Shared\BaseExerciseHistoryService;

class ExerciseHistoryChinaService extends BaseExerciseHistoryService
{
    protected string $sessionModel     = ExerciseSessionChina::class;
    protected string $mcqOptionModel   = ExerciseMcqOptionChina::class;
    protected string $vocabularyModel  = VocabularyChina::class;
    protected string $defaultSessionType = 'hanzi_meaning';

    /**
     * Chinese luôn là MCQ, nên options luôn được trả về
     */
    protected function buildSessionTypeResult(array $result, array $snap, $session): array
    {
        $result['session_type'] = $session->session_type ?? $this->defaultSessionType;
        $result['options']      = $snap['options'] ?? null;
        return $result;
    }
}
