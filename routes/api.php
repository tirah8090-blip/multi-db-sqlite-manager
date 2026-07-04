<?php

use App\Http\Controllers\Api\V1\AcademicYearController;
use App\Http\Controllers\Api\V1\AnalyticsController;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\DomainController;
use App\Http\Controllers\Api\V1\DosenController;
use App\Http\Controllers\Api\V1\EnrollmentController;
use App\Http\Controllers\Api\V1\ProgramStudyController;
use App\Http\Controllers\Api\V1\StudentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

// Public routes (no auth required)
Route::post('/v1/auth/login', function (Illuminate\Http\Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = \App\Models\User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['The provided credentials do not match our records.'],
        ]);
    }

    $token = $user->createToken('auth-token')->plainTextToken;

    return response()->json([
        'status' => 'success',
        'data' => [
            'user' => $user,
            'token' => $token,
        ],
    ]);
});

// Protected routes (auth:sanctum required)
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/auth/logout', function () {
        auth()->user()->currentAccessToken()->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Logged out successfully',
        ]);
    });

    Route::get('/user', function () {
        return response()->json([
            'status' => 'success',
            'data' => auth()->user(),
        ]);
    });

    // CRUD routes for all entities
    Route::apiResource('students', StudentController::class);
    Route::apiResource('dosens', DosenController::class);
    Route::apiResource('courses', CourseController::class);
    Route::apiResource('enrollments', EnrollmentController::class);
    Route::apiResource('program-studies', ProgramStudyController::class)->parameters([
        'program-studies' => 'programStudy',
    ]);
    Route::apiResource('academic-years', AcademicYearController::class)->parameters([
        'academic-years' => 'academicYear',
    ]);

    // Admin routes
    Route::prefix('admin')->group(function () {
        // Domain management with rate limiting on write operations
        Route::post('/domains', [DomainController::class, 'store'])->middleware('throttle:domain-create');
        Route::delete('/domains/{domain}', [DomainController::class, 'destroy'])->middleware('throttle:domain-delete');
        Route::apiResource('domains', DomainController::class)->except(['store', 'destroy']);
        Route::get('/domains/{domain}/stats', [DomainController::class, 'stats']);

        // Analytics
        Route::get('/analytics/overview', [AnalyticsController::class, 'overview']);
    });
});
