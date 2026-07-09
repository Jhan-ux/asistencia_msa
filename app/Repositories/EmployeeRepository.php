<?php

namespace App\Repositories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;

class EmployeeRepository extends BaseRepository
{
    protected function model(): string
    {
        return Employee::class;
    }

    public function findByCode(string $code): ?Employee
    {
        return $this->findFirstByField('code', $code);
    }

    public function findByDocument(string $document): ?Employee
    {
        return $this->findFirstByField('document', $document);
    }

    public function findByBranch(int $branchId): Collection
    {
        return $this->findByField('branch_id', $branchId);
    }

    public function findActive(): Collection
    {
        return $this->findWhere(['is_active' => true]);
    }

    public function countByBranch(int $branchId): int
    {
        return $this->countWhere(['branch_id' => $branchId, 'is_active' => true]);
    }

    public function countByDepartment(string $department): int
    {
        return $this->countWhere(['department' => $department, 'is_active' => true]);
    }

    public function getDepartments(): array
    {
        return Employee::where('is_active', true)
            ->whereNotNull('department')
            ->distinct()
            ->pluck('department')
            ->toArray();
    }

    public function getPositions(): array
    {
        return Employee::where('is_active', true)
            ->whereNotNull('position')
            ->distinct()
            ->pluck('position')
            ->toArray();
    }
}