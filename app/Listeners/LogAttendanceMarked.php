<?php

namespace App\Listeners;

use App\Events\AttendanceMarked;
use App\Models\Attendance;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class LogAttendanceMarked
{
    public function handle(AttendanceMarked $event): void
    {
        AuditLog::create([
            'organization_id' => $event->attendance->organization_id,
            'user_id' => $event->attendance->employee?->user_id,
            'action' => 'attendance_marked',
            'model_type' => Attendance::class,
            'model_id' => $event->attendance->id,
            'description' => 'Marcación de asistencia: ' . ($event->attendance->entry_time && !$event->attendance->exit_time ? 'Entrada' : 'Salida'),
            'new_values' => $event->attendance->toArray(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}