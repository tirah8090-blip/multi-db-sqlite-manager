<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DomainController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\ProgramStudyController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/', fn () => redirect()->route('admin.dashboard'));

// Protected admin routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('domains', DomainController::class);
    Route::resource('students', StudentController::class);
    Route::resource('dosens', DosenController::class);
    Route::resource('courses', CourseController::class);
    Route::resource('enrollments', EnrollmentController::class);
    Route::resource('program-studies', ProgramStudyController::class);
    Route::resource('academic-years', AcademicYearController::class);
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
});
