<?php

namespace App\Policies;

use App\Models\SurveyResponse;
use App\Models\User;

class SurveyResponsePolicy
{
    public function view(User $user, SurveyResponse $entry): bool
    {
        return $user->isAdmin() || $entry->user_id === $user->id;
    }

    public function update(User $user, SurveyResponse $entry): bool
    {
        return $user->isInterviewer() && $entry->user_id === $user->id;
    }

    /**
     * Survey entries are never deleted; edits are tracked instead.
     */
    public function delete(User $user, SurveyResponse $entry): bool
    {
        return false;
    }
}
