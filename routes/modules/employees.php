<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    Route::get('/employees', [EmployeeController::class, 'index'])
        ->middleware('can:view employees')
        ->name('employees.index');

    Route::get('/employees/create', [EmployeeController::class, 'create'])
        ->middleware('can:manage employees')
        ->name('employees.create');

    Route::post('/employees', [EmployeeController::class, 'store'])
        ->middleware('can:manage employees')
        ->name('employees.store');

    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])
        ->middleware('can:manage employees')
        ->name('employees.edit');

    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])
        ->middleware('can:view employees')
        ->name('employees.show');

    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])
        ->middleware('can:manage employees')
        ->name('employees.update');

});