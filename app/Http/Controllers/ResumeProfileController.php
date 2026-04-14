<?php

namespace App\Http\Controllers;

use App\Models\ResumeProfile;
use App\Http\Requests\ResumeProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Inertia\Inertia;

class ResumeProfileController extends Controller
{
    public function index()
    {
        $profiles = auth()->user()->resumeProfiles()
            ->get()
            ->map(fn($p) => array_merge($p->toArray(), [
                'full_name' => $p->full_name,
            ]));

        return Inertia::render('ResumeProfiles/Index', [
            'profiles' => $profiles,
        ]);
    }

    public function create()
    {
        return Inertia::render('ResumeProfiles/Create');
    }

    public function store(ResumeProfileRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $profile = ResumeProfile::create($data);

        return redirect()->route('resume-profiles.education.create', ['resume_profile' => $profile->id])
            ->with('success', 'Profile created. Now add your education.');
    }

    public function edit(ResumeProfile $resumeProfile)
    {
        $this->authorize('update', $resumeProfile);

        return Inertia::render('ResumeProfiles/Edit', [
            'profile' => array_merge($resumeProfile->toArray(), [
                'profile_image_url' => $resumeProfile->profile_image
                    ? Storage::disk('public')->url($resumeProfile->profile_image)
                    : null,
            ])
        ]);
    }

    public function update(ResumeProfileRequest $request, ResumeProfile $resumeProfile)
    {
        $this->authorize('update', $resumeProfile);

        $data = $request->validated();

        if ($request->hasFile('profile_image')) {
            if ($resumeProfile->profile_image) {
                Storage::disk('public')->delete($resumeProfile->profile_image);
            }
            $data['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $resumeProfile->update($data);

        return redirect()->route('resume-profiles.index')
            ->with('success', 'Resume profile updated successfully.');
    }

    public function destroy(ResumeProfile $resumeProfile)
    {
        $this->authorize('delete', $resumeProfile);

        if ($resumeProfile->profile_image) {
            Storage::disk('public')->delete($resumeProfile->profile_image);
        }

        $resumeProfile->delete();

        return redirect()->route('resume-profiles.index')
            ->with('success', 'Resume profile deleted successfully.');
    }

    public function preview(ResumeProfile $resumeProfile)
    {
        $this->authorize('view', $resumeProfile);

        $resumeProfile->load(['education', 'workExperiences', 'skills']);

        return Inertia::render('ResumeProfiles/Preview', [
            'profile' => array_merge($resumeProfile->toArray(), [
                'work_experiences' => $resumeProfile->workExperiences->toArray(),
                'education'        => $resumeProfile->education->toArray(),
                'skills'           => $resumeProfile->skills->toArray(),
            ]),
        ]);
    }

    public function downloadPdf()
    {
        $profiles = auth()->user()->resumeProfiles()
            ->get()
            ->map(fn($p) => array_merge($p->toArray(), [
                'full_name' => $p->full_name,
            ]));

        return Inertia::render('ResumeProfiles/DownloadPdf', [
            'profiles' => $profiles,
        ]);
    }

    public function pdf(ResumeProfile $resumeProfile)
    {
        $this->authorize('view', $resumeProfile);

        $resumeProfile->load(['education', 'workExperiences', 'skills']);

        $profile = $resumeProfile->toArray();
        $profile['work_experiences'] = $resumeProfile->workExperiences->toArray();
        $profile['education']        = $resumeProfile->education->toArray();
        $profile['skills']           = $resumeProfile->skills->toArray();
        $profile['full_name']        = $resumeProfile->full_name;

        $pdf = Pdf::loadView('resume.pdf', ['profile' => $profile]);

        return $pdf->download($resumeProfile->full_name . '-resume.pdf');
    }
}