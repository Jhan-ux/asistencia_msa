<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\QrController;
use App\Livewire\AttendanceMarker;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/asistencia', AttendanceMarker::class)->middleware(['auth'])->name('attendance.marker');
Route::get('/qr/generar', [QrController::class, 'generateAndRedirect'])->middleware(['auth'])->name('qr.generate');
Route::get('/qr/{token}', [QrController::class, 'show'])->name('qr.show');
Route::post('/api/attendance/mark', [AttendanceController::class, 'mark'])->name('attendance.mark');
Route::get('/api/attendance/status', [AttendanceController::class, 'status'])->middleware('auth:sanctum');

require __DIR__.'/auth.php';
