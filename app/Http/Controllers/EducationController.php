<?php

namespace App\Http\Controllers;

use App\Models\ResumeProfile;
use App\Models\Education;
use App\Http\Requests\EducationRequest;
use Inertia\Inertia;

class EducationController extends Controller
{
    public function index(ResumeProfile $resumeProfile)
    {
        $this->authorize('view', $resumeProfile);

        $education = $resumeProfile->education()
            ->orderBy('start_date', 'desc')
            ->get();

        return Inertia::render('Education/Index', [
            'resumeProfile' => $resumeProfile,
            'education'     => $education,
        ]);
    }

    public function create(ResumeProfile $resumeProfile)
    {
        return redirect()->route('dashboard');
    }

    public function store(EducationRequest $request, ResumeProfile $resumeProfile)
    {
        $this->authorize('view', $resumeProfile);

        $resumeProfile->education()->create($request->validated());

        return redirect()->route('resume-profiles.education.index', $resumeProfile)
            ->with('message', 'Education added successfully');
    }

    public function edit(ResumeProfile $resumeProfile, Education $education)
    {
        $this->authorize('view', $resumeProfile);
        $this->authorize('update', $education);

        return Inertia::render('Education/Edit', [
            'resumeProfile' => $resumeProfile,
            'education'     => $education,
        ]);
    }

    public function update(EducationRequest $request, ResumeProfile $resumeProfile, Education $education)
    {
        $this->authorize('view', $resumeProfile);
        $this->authorize('update', $education);

        $education->update($request->validated());

        return redirect()->route('resume-profiles.education.index', $resumeProfile)
            ->with('message', 'Education updated successfully');
    }

    public function destroy(ResumeProfile $resumeProfile, Education $education)
    {
        $this->authorize('view', $resumeProfile);
        $this->authorize('delete', $education);

        $education->delete();

        return redirect()->route('resume-profiles.education.index', $resumeProfile)
            ->with('message', 'Education deleted successfully');
    }
}
