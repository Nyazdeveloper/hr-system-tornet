<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EmployeeController;
use App\Http\Controllers\Api\V1\PositionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes  (routes/api.php)
|--------------------------------------------------------------------------
| FIX: Apply throttle:10,1 (10 req/minute) to all API routes as required.
| Auth endpoints get a stricter separate limiter to prevent brute-force.
*/

Route::prefix('v1')->group(function () {

    // Auth — stricter rate limit (5/min) to prevent brute-force on login
    Route::middleware('throttle:5,1')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login',    [AuthController::class, 'login']);
    });

    // Protected routes — 10 requests per minute as per assignment requirement
    Route::middleware(['auth:sanctum', 'throttle:10,1'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);

        // Employee special routes must be registered BEFORE the apiResource
        // to prevent {employee} catching "export", "import", "no-salary-change"
        Route::get('employees/export',                            [EmployeeController::class, 'export']);
        Route::post('employees/import',                           [EmployeeController::class, 'import']);
        Route::get('employees/no-salary-change/{months}',         [EmployeeController::class, 'noSalaryChange']);
        Route::get('employees/{employee}/hierarchy',              [EmployeeController::class, 'hierarchy']);
        Route::get('employees/{employee}/hierarchy-with-salary',  [EmployeeController::class, 'hierarchyWithSalary']);
        Route::apiResource('employees', EmployeeController::class);

        Route::apiResource('positions', PositionController::class);
    });
});