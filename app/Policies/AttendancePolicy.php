<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Attendance;
use Illuminate\Auth\Access\HandlesAuthorization;

class AttendancePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view attendances');
    }

    public function view(User $user, Attendance $attendance): bool
    {
        if ($user->hasPermissionTo('view attendances')) {
            if ($user->hasRole('super_admin') || $user->hasRole('admin')) {
                return true;
            }
            return $user->employee?->organization_id === $attendance->organization_id;
        }
        return $user->employee_id === $attendance->employee_id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('mark attendance');
    }

    public function update(User $user, Attendance $attendance): bool
    {
        return $user->hasPermissionTo('edit attendances');
    }

    public function delete(User $user, Attendance $attendance): bool
    {
        return $user->hasPermissionTo('delete attendances');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export reports');
    }
}