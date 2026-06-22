<?php

use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SettingController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::match(['POST', 'PUT'], '/profile', [ProfileController::class, 'update']);

    Route::get('/settings/location', [SettingController::class, 'location']);

    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{course}/today', [CourseController::class, 'today']);
    Route::post('/courses/{course}/check-in', [CourseController::class, 'checkIn']);
    Route::post('/courses/{course}/check-out', [CourseController::class, 'checkOut']);

    Route::get('/attendance/history', [AttendanceController::class, 'history']);
});
