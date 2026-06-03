<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vocabulary;

class VocabularyPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Vocabulary $vocabulary): bool
    {
        return $user->id === $vocabulary->user_id || $user->hasRole('admin');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Vocabulary $vocabulary): bool
    {
        return $user->id === $vocabulary->user_id || $user->hasRole('admin');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Vocabulary $vocabulary): bool
    {
        return $user->id === $vocabulary->user_id || $user->hasRole('admin');
    }
}
