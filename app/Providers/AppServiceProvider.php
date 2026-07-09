<?php

namespace App\Providers;

use App\Events\AttendanceMarked;
use App\Events\LeaveRequestApproved;
use App\Listeners\LogAttendanceMarked;
use App\Models\Attendance;
use App\Models\Employee;
use App\Policies\AttendancePolicy;
use App\Policies\EmployeePolicy;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Register event listeners
        Event::listen(
            AttendanceMarked::class,
            LogAttendanceMarked::class,
        );

        // Register policies
        Gate::policy(Attendance::class, AttendancePolicy::class);
        Gate::policy(Employee::class, EmployeePolicy::class);

        // Implicitly grant "super_admin" all permissions
        Gate::before(function ($user, $ability) {
            return $user->hasRole('super_admin') ? true : null;
        });
    }
}