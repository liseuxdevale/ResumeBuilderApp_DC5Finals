<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ResumeProfile;
use Illuminate\Http\Request;

class ResumeStatsController extends Controller
{
    public function stats($profileId)
    {
        $profile = ResumeProfile::withCount(['education', 'workExperiences', 'skills'])
            ->where('user_id', auth()->id())
            ->findOrFail($profileId);

        return response()->json([
            'education_count' => $profile->education_count,
            'work_experiences_count' => $profile->work_experiences_count,
            'skills_count' => $profile->skills_count,
            'profile_name' => $profile->full_name
        ]);
    }
}
