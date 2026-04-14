<?php

namespace App\Policies;

use App\Models\Education;
use App\Models\User;

class WorkExperiencePolicy
{
    public function view(User $user, Education $education): bool
    {
        return $user->id === $education->resumeProfile->user_id;
    }

    public function update(User $user, Education $education): bool
    {
        return $user->id === $education->resumeProfile->user_id;
    }

    public function delete(User $user, Education $education): bool
    {
        return $user->id === $education->resumeProfile->user_id;
    }
}
