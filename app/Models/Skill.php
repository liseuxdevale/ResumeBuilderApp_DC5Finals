<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Skill extends Model
{
    protected $fillable = [
        'resume_profile_id', 'skill_name', 'proficiency_level'
    ];

    public function resumeProfile(): BelongsTo
    {
        return $this->belongsTo(ResumeProfile::class);
    }
}
