<?php

namespace App\Services\English;

use App\Models\ExerciseSession;
use App\Models\ExerciseMcqOption;
use App\Models\Vocabulary;
use App\Services\Shared\BaseExerciseHistoryService;

class ExerciseHistoryService extends BaseExerciseHistoryService
{
    protected string $sessionModel     = ExerciseSession::class;
    protected string $mcqOptionModel   = ExerciseMcqOption::class;
    protected string $vocabularyModel  = Vocabulary::class;
    protected string $defaultSessionType = 'fill';
}
