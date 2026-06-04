<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveRequestController;

Route::get('/', [AuthController::class, 'showLogin']);

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | AI FEATURE
    |--------------------------------------------------------------------------
    */

    Route::post('/ai/generate-reason', [LeaveRequestController::class, 'generateReason'])
        ->name('ai.generate.reason');

    /*
    |--------------------------------------------------------------------------
    | DASHBOARDS
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('dashboard.admin');

    Route::get('/dashboard/manager', [DashboardController::class, 'manager'])
        ->middleware('role:manager')
        ->name('dashboard.manager');

    Route::get('/dashboard/employee', [DashboardController::class, 'employee'])
        ->middleware('role:employee')
        ->name('dashboard.employee');

    Route::get('/dashboard/employee/leaves', [LeaveRequestController::class, 'myLeaves'])
        ->name('dashboard.employee.leaves');

    /*
    |--------------------------------------------------------------------------
    | ADMIN ONLY
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin'])->group(function () {

        Route::resource('departments', DepartmentController::class);

    });

    /*
    |--------------------------------------------------------------------------
    | ADMIN + MANAGER
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin,manager'])->group(function () {

        Route::resource('employees', EmployeeController::class);

        Route::get('/leave/{id}/approve', [LeaveRequestController::class, 'approve'])
            ->name('leave.approve');

        Route::get('/leave/{id}/reject', [LeaveRequestController::class, 'reject'])
            ->name('leave.reject');

    });

    /*
    |--------------------------------------------------------------------------
    | ALL ROLES
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:employee,admin,manager'])->group(function () {

        Route::resource('leave_requests', LeaveRequestController::class);

    });

});