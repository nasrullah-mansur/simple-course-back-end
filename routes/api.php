<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// ============= Auth Routes ============================
Route::post("/register", [AuthController::class, "register"]);
Route::post("/login", [AuthController::class, "login"]);
Route::get('/login', [AuthController::class, "login_view"]);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
});

// ============= Public Routes ============================
Route::controller(FrontController::class)->group(function () {
    Route::get('courses', 'index');
    Route::get('courses/{id}', 'course_view');
});


Route::middleware('auth:sanctum')->group(function () {
    // ============= Protected (Admin only) ==============================
    Route::middleware('admin')->controller(CourseController::class)->group(function () {
        Route::post('courses', 'create');
        Route::post('courses/{id}', 'update');
        Route::delete('courses/{id}', 'delete');
    });

    Route::middleware('admin')->controller(DashboardController::class)->group(function () {
        Route::get('dashboard', 'dashboard');
    });

    Route::middleware('admin')->controller(StudentController::class)->group(function () {
        Route::get('students', 'students');
    });


    // ============= Protected (Student only) ============================
    Route::middleware('student')->group(function () {
        Route::get('/my-courses', [EnrollController::class, 'my_courses']);
        Route::post('/enroll/{course_id}', [EnrollController::class, 'enroll']);
    });
});
