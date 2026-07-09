<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Auth\Access\HandlesAuthorization;

class EmployeePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view employees');
    }

    public function view(User $user, Employee $employee): bool
    {
        if ($user->hasPermissionTo('view employees')) {
            if ($user->hasRole('super_admin') || $user->hasRole('admin')) {
                return true;
            }
            return $user->organization_id === $employee->organization_id;
        }
        return $user->employee?->id === $employee->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create employees');
    }

    public function update(User $user, Employee $employee): bool
    {
        return $user->hasPermissionTo('edit employees');
    }

    public function delete(User $user, Employee $employee): bool
    {
        return $user->hasPermissionTo('delete employees');
    }
}