<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResumeProfile extends Model
{
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'job_title',
        'email',
        'phone',
        'address',
        'zip_code',
        'city',
        'dob_day',
        'dob_month',
        'dob_year',
        'place_of_birth',
        'driving_license',
        'gender',
        'nationality',
        'marital_status',
        'linkedin',
        'website',
        'summary',
        'profile_image',
    ];

    protected $appends = ['full_name', 'profile_image_url'];

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getProfileImageUrlAttribute(): ?string
    {
        return $this->profile_image
            ? asset('storage/' . $this->profile_image)
            : null;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function education(): HasMany
    {
        return $this->hasMany(Education::class);
    }

    public function workExperiences(): HasMany
    {
        return $this->hasMany(WorkExperience::class);
    }

    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class);
    }
}