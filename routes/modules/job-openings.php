<?php

use App\Http\Controllers\JobOpeningController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'can:manage recruitment'])
    ->resource('job-openings', JobOpeningController::class);
