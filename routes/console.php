<?php

use Illuminate\Support\Facades\Schedule;
use App\Console\Commands\GenerateQrTokens;
use App\Console\Commands\CheckMissedAttendances;

/*
|--------------------------------------------------------------------------
| Console Routes - MSA Automotriz Attendance System
|--------------------------------------------------------------------------
*/

// Generate QR tokens every 30 seconds for active branches
Schedule::call(function () {
    $branches = \App\Models\Branch::where('is_active', true)->get();
    $service = app(\App\Services\AttendanceService::class);
    foreach ($branches as $branch) {
        $service->createToken($branch->organization_id, $branch->id);
    }
})->everyThirtySeconds()->name('generate-qr-tokens');

// Check for missed attendances at 10:00 and 19:00
Schedule::command('msa:check-attendances')
    ->twiceDaily(10, 19)
    ->name('check-missed-attendances');

// Clean up expired QR tokens every hour
Schedule::call(function () {
    \App\Models\AttendanceToken::where('expires_at', '<', now()->subHour())
        ->where('is_active', true)
        ->update(['is_active' => false]);
})->hourly()->name('cleanup-expired-tokens');

// Backup database daily at 2 AM
Schedule::command('backup:run --only-db')
    ->dailyAt('02:00')
    ->name('daily-database-backup');

// Clean old audit logs (keep 90 days)
Schedule::call(function () {
    \App\Models\AuditLog::where('created_at', '<', now()->subDays(90))->delete();
})->dailyAt('03:00')->name('cleanup-old-audit-logs');