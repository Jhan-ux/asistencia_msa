<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\Employee;
use App\Notifications\AttendanceAlert;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckMissedAttendances extends Command
{
    protected $signature = 'msa:check-attendances';
    protected $description = 'Verifica empleados que no registraron entrada o salida';

    public function handle(): int
    {
        $today = Carbon::today();
        $now = Carbon::now();

        // Check employees who haven't marked entry by 10 AM
        if ($now->hour >= 10) {
            $employees = Employee::where('is_active', true)
                ->whereDoesntHave('attendances', function ($q) use ($today) {
                    $q->whereDate('date', $today);
                })->get();

            foreach ($employees as $employee) {
                if ($employee->user) {
                    $employee->user->notify(new AttendanceAlert(
                        new Attendance(['date' => $today, 'employee_id' => $employee->id]),
                        'missing_entry'
                    ));
                }
            }

            $this->info("Notificaciones de entrada faltante enviadas a {$employees->count()} empleados.");
        }

        // Check employees who haven't marked exit by 7 PM
        if ($now->hour >= 19) {
            $employees = Employee::where('is_active', true)
                ->whereHas('attendances', function ($q) use ($today) {
                    $q->whereDate('date', $today)->whereNull('exit_time');
                })->get();

            foreach ($employees as $employee) {
                if ($employee->user) {
                    $employee->user->notify(new AttendanceAlert(
                        new Attendance(['date' => $today, 'employee_id' => $employee->id]),
                        'missing_exit'
                    ));
                }
            }

            $this->info("Notificaciones de salida faltante enviadas a {$employees->count()} empleados.");
        }

        return Command::SUCCESS;
    }
}

