<?php

namespace App\Http\Controllers;

use App\Models\ResumeProfile;
use App\Models\WorkExperience;
use App\Http\Requests\WorkExperienceRequest;
use Inertia\Inertia;

class WorkExperienceController extends Controller
{
    public function index(ResumeProfile $resumeProfile)
    {
        $this->authorize('view', $resumeProfile);

        $workExperiences = $resumeProfile->workExperiences()
            ->orderBy('start_date', 'desc')
            ->get();

        return Inertia::render('WorkExperiences/Index', [
            'resumeProfile' => $resumeProfile,
            'workExperiences' => $workExperiences
        ]);
    }

    public function create(ResumeProfile $resumeProfile)
    {
        $this->authorize('view', $resumeProfile);

        return Inertia::render('WorkExperiences/Create', [
            'resumeProfile' => $resumeProfile
        ]);
    }

    public function store(WorkExperienceRequest $request, ResumeProfile $resumeProfile)
    {
        $this->authorize('view', $resumeProfile);

        $resumeProfile->workExperiences()->create($request->validated());

        return redirect()->route('resume-profiles.work-experiences.index', $resumeProfile)
            ->with('message', 'Work experience added successfully');
    }

    public function edit(ResumeProfile $resumeProfile, WorkExperience $workExperience)
    {
        $this->authorize('view', $resumeProfile);
        $this->authorize('update', $workExperience);

        return Inertia::render('WorkExperiences/Edit', [
            'resumeProfile' => $resumeProfile,
            'workExperience' => $workExperience
        ]);
    }

    public function update(WorkExperienceRequest $request, ResumeProfile $resumeProfile, WorkExperience $workExperience)
    {
        $this->authorize('view', $resumeProfile);
        $this->authorize('update', $workExperience);

        $workExperience->update($request->validated());

        return redirect()->route('resume-profiles.work-experiences.index', $resumeProfile)
            ->with('message', 'Work experience updated successfully');
    }

    public function destroy(ResumeProfile $resumeProfile, WorkExperience $workExperience)
    {
        $this->authorize('view', $resumeProfile);
        $this->authorize('delete', $workExperience);

        $workExperience->delete();

        return redirect()->route('resume-profiles.work-experiences.index', $resumeProfile)
            ->with('message', 'Work experience deleted successfully');
    }
}
