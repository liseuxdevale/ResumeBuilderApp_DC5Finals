<?php

use App\Http\Controllers\API\ResumeStatsController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/resume-stats/{profileId}', [ResumeStatsController::class, 'stats']);
});
