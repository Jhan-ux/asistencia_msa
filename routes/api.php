<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AttendanceApiController;
use App\Http\Controllers\Api\BranchController;

/*
|--------------------------------------------------------------------------
| API Routes - MSA Automotriz Attendance System
|--------------------------------------------------------------------------
*/

// Public routes
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/logout-all', [AuthController::class, 'logoutAllDevices']);
    Route::get('/auth/user', [AuthController::class, 'user']);
    Route::get('/auth/sessions', [AuthController::class, 'activeSessions']);

    // Attendance
    Route::post('/attendance/mark', [AttendanceApiController::class, 'mark']);
    Route::get('/attendance/status', [AttendanceApiController::class, 'status']);
    Route::get('/attendance/history', [AttendanceApiController::class, 'history']);
    Route::get('/attendance/token', [AttendanceApiController::class, 'todayToken']);

    // Branches
    Route::get('/branches', [BranchController::class, 'index']);
    Route::get('/branches/{branch}', [BranchController::class, 'show']);

    // Employee info
    Route::get('/employee/me', function (\Illuminate\Http\Request $request) {
        return $request->user()->employee?->load(['branch', 'schedule', 'attendances' => function ($q) {
            $q->latest()->take(30);
        }]);
    });
});