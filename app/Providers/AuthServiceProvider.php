<?php

namespace App\Providers;

use App\Models\ResumeProfile;
use App\Models\Education;
use App\Models\WorkExperience;
use App\Models\Skill;
use App\Policies\ResumeProfilePolicy;
use App\Policies\EducationPolicy;
use App\Policies\WorkExperiencePolicy;
use App\Policies\SkillPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        ResumeProfile::class => ResumeProfilePolicy::class,
        Education::class => EducationPolicy::class,
        WorkExperience::class => WorkExperiencePolicy::class,
        Skill::class => SkillPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}