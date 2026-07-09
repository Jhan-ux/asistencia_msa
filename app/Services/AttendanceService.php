<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\AttendanceToken;
use App\Models\Branch;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Str;

class AttendanceService
{
    public function mark(Employee $employee, string $type, AttendanceToken $token, array $meta): Attendance
    {
        $now = Carbon::now();
        $date = $now->toDateString();

        $attendance = Attendance::firstOrNew([
            'employee_id' => $employee->id,
            'date' => $date,
        ], [
            'organization_id' => $employee->organization_id,
            'branch_id' => $token->branch_id,
            'status' => 'pending',
        ]);

        if ($type === 'entry' && $attendance->entry_time) {
            throw new \Exception('La entrada ya fue registrada.');
        }

        if ($type === 'exit' && $attendance->exit_time) {
            throw new \Exception('La salida ya fue registrada.');
        }

        if ($type === 'entry') {
            $attendance->entry_time = $now;
            $attendance->entry_latitude = $meta['latitude'] ?? null;
            $attendance->entry_longitude = $meta['longitude'] ?? null;
            $attendance->entry_distance = $meta['distance'] ?? null;
            $attendance->entry_ip = $meta['ip'] ?? null;
            $attendance->entry_user_agent = $meta['user_agent'] ?? null;
            $attendance->entry_token = $token->token;
        } else {
            $attendance->exit_time = $now;
            $attendance->exit_latitude = $meta['latitude'] ?? null;
            $attendance->exit_longitude = $meta['longitude'] ?? null;
            $attendance->exit_distance = $meta['distance'] ?? null;
            $attendance->exit_ip = $meta['ip'] ?? null;
            $attendance->exit_user_agent = $meta['user_agent'] ?? null;
            $attendance->exit_token = $token->token;
        }

        $this->calculateStatus($attendance, $employee);
        $attendance->save();

        $token->used_at = $now;
        $token->is_active = false;
        $token->save();

        return $attendance;
    }

    protected function calculateStatus(Attendance $attendance, Employee $employee): void
    {
        $schedule = $employee->schedule;
        if (! $schedule) {
            $attendance->status = 'ok';
            return;
        }

        $day = strtolower(now()->format('l'));
        $entryField = "{$day}_entry";
        $exitField = "{$day}_exit";

        if ($attendance->entry_time && $schedule->$entryField) {
            $expectedEntry = Carbon::parse($attendance->date . ' ' . $schedule->$entryField);
            $tolerance = $schedule->tolerance_minutes;
            if ($attendance->entry_time->gt($expectedEntry->addMinutes($tolerance))) {
                $attendance->late_minutes = (int) $attendance->entry_time->diffInMinutes($expectedEntry);
            }
        }

        if ($attendance->exit_time && $schedule->$exitField) {
            $expectedExit = Carbon::parse($attendance->date . ' ' . $schedule->$exitField);
            $tolerance = $schedule->tolerance_minutes;
            if ($attendance->exit_time->lt($expectedExit->subMinutes($tolerance))) {
                $attendance->early_exit_minutes = (int) $expectedExit->diffInMinutes($attendance->exit_time);
            }
            $attendance->worked_minutes = (int) $attendance->exit_time->diffInMinutes($attendance->entry_time);
        }

        if ($attendance->late_minutes > 0 && $attendance->early_exit_minutes > 0) {
            $attendance->status = 'late_and_early';
        } elseif ($attendance->late_minutes > 0) {
            $attendance->status = 'late';
        } elseif ($attendance->early_exit_minutes > 0) {
            $attendance->status = 'early_exit';
        } else {
            $attendance->status = 'ok';
        }
    }

    public function createToken(int $organizationId, ?int $branchId): AttendanceToken
    {
        $ttl = (int) config('msa.qr_ttl_seconds', 300);
        return AttendanceToken::create([
            'organization_id' => $organizationId,
            'branch_id' => $branchId,
            'token' => Str::random(32),
            'expires_at' => now()->addSeconds($ttl),
        ]);
    }

    public function validateToken(string $token): AttendanceToken
    {
        $record = AttendanceToken::where('token', $token)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->whereNull('used_at')
            ->first();

        if (! $record) {
            throw new \Exception('Token inválido o expirado.');
        }

        return $record;
    }

    public function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): int
    {
        $earthRadius = 6371000;
        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);
        $a = sin($latDelta / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($lonDelta / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return (int) round($earthRadius * $c);
    }
}
