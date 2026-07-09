<?php

namespace App\Repositories;

use App\Models\Attendance;
use App\Enums\AttendanceStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class AttendanceRepository extends BaseRepository
{
    protected function model(): string
    {
        return Attendance::class;
    }

    public function findByEmployee(int $employeeId, array $filters = []): LengthAwarePaginator
    {
        $query = Attendance::where('employee_id', $employeeId);

        if (!empty($filters['from'])) {
            $query->whereDate('date', '>=', Carbon::parse($filters['from']));
        }
        if (!empty($filters['to'])) {
            $query->whereDate('date', '<=', Carbon::parse($filters['to']));
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('date', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    public function findByDate(string $date): Collection
    {
        return $this->findByField('date', $date);
    }

    public function findByEmployeeAndDate(int $employeeId, string $date): ?Attendance
    {
        return Attendance::where('employee_id', $employeeId)
            ->whereDate('date', $date)
            ->first();
    }

    public function todayAttendances(): Collection
    {
        $today = now()->toDateString();
        return Attendance::whereDate('date', $today)
            ->with('employee.user')
            ->get();
    }

    public function todayStats(): array
    {
        $today = now()->toDateString();

        $total = Attendance::whereDate('date', $today)->count();
        $present = Attendance::whereDate('date', $today)->where('status', 'ok')->count();
        $late = Attendance::whereDate('date', $today)->where(function ($q) {
            $q->where('status', 'late')->orWhere('status', 'late_and_early');
        })->count();
        $absent = Attendance::whereDate('date', $today)->where('status', 'absent')->count();

        return [
            'total' => $total,
            'present' => $present,
            'late' => $late,
            'absent' => $absent,
        ];
    }

    public function getPunctualityRanking(int $limit = 10): Collection
    {
        return Attendance::selectRaw('employee_id, COUNT(*) as total, SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as on_time,
            ROUND(AVG(CASE WHEN late_minutes > 0 THEN late_minutes ELSE 0 END), 1) as avg_late')
            ->addBinding(['ok'], 'select')
            ->with('employee.user')
            ->groupBy('employee_id')
            ->orderBy('on_time', 'desc')
            ->orderBy('avg_late', 'asc')
            ->limit($limit)
            ->get();
    }

    public function monthlyReport(int $year, ?int $month = null, ?int $employeeId = null): Collection
    {
        $query = Attendance::whereYear('date', $year);

        if ($month) {
            $query->whereMonth('date', $month);
        }
        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        return $query->with('employee.user')->orderBy('date')->get();
    }
}