<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ResumeProfile;

class ResumeProfilePolicy
{
    public function view(User $user, ResumeProfile $resumeProfile): bool
    {
        return $user->id === $resumeProfile->user_id;
    }

    public function update(User $user, ResumeProfile $resumeProfile): bool
    {
        return $user->id === $resumeProfile->user_id;
    }

    public function delete(User $user, ResumeProfile $resumeProfile): bool
    {
        return $user->id === $resumeProfile->user_id;
    }
}
