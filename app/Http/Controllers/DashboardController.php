<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $profileIds = $user->resumeProfiles()->pluck('id');

        return Inertia::render('Dashboard', [
            'profilesCount'  => $user->resumeProfiles()->count(),
            'recentProfiles' => $user->resumeProfiles()->latest()->take(3)->get(),
            'totalEducation' => \App\Models\Education::whereIn('resume_profile_id', $profileIds)->count(),
            'totalSkills'    => \App\Models\Skill::whereIn('resume_profile_id', $profileIds)->count(),
        ]);
    }
}
