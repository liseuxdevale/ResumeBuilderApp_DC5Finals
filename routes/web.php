<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResumeProfileController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\WorkExperienceController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\DashboardController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // PDF routes (must be above resource)
    Route::get('/resume-profiles/download-pdf', [ResumeProfileController::class, 'downloadPdf'])
        ->name('resume-profiles.download-pdf');
    Route::get('/resume-profiles/{resumeProfile}/pdf', [ResumeProfileController::class, 'pdf'])
        ->name('resume-profiles.pdf');

    // Resume Profiles
    Route::resource('resume-profiles', ResumeProfileController::class)->except(['show']);
    Route::get('resume-profiles/{resumeProfile}/preview', [ResumeProfileController::class, 'preview'])
        ->name('resume-profiles.preview');

    // Nested resources
    Route::resource('resume-profiles.education', EducationController::class)->shallow();
    Route::resource('resume-profiles.work-experiences', WorkExperienceController::class)->shallow();
    Route::resource('resume-profiles.skills', SkillController::class)->shallow();
});

require __DIR__.'/auth.php';