<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Auth::routes(['register' => false]);

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::resource('departments', DepartmentController::class)
    ->only(['index'])
    ->middleware(['auth', 'can:view departments']);

Route::resource('departments', DepartmentController::class)
    ->except(['index', 'show'])
    ->middleware(['auth', 'can:manage departments']);

Route::get('/branches', [BranchController::class, 'index'])
    ->name('branches.index')
    ->middleware(['auth', 'can:manage departments']);

// Each module has its own file in routes/modules
foreach (glob(__DIR__.'/modules/*.php') as $file) {
    require $file;
}
