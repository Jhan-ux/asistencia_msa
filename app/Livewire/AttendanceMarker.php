<?php

namespace App\Livewire;

use App\Models\Branch;
use App\Services\AttendanceService;
use Livewire\Component;
use Livewire\Attributes\On;

class AttendanceMarker extends Component
{
    public ?string $status = null;
    public ?string $entryTime = null;
    public ?string $exitTime = null;
    public ?string $message = null;
    public ?string $messageType = null;
    public array $branches = [];
    public ?int $selectedBranchId = null;
    public ?Branch $nearestBranch = null;
    public ?int $distance = null;
    public bool $withinRange = false;
    public ?string $qrToken = null;
    public array $deviceInfo = [];

    protected AttendanceService $attendanceService;

    public function boot(AttendanceService $attendanceService): void
    {
        $this->attendanceService = $attendanceService;
    }

    public function mount(): void
    {
        $employee = auth()->user()->employee;
        if ($employee) {
            $today = $employee->attendances()->whereDate('date', today())->first();
            $this->entryTime = $today?->entry_time?->format('H:i');
            $this->exitTime = $today?->exit_time?->format('H:i');

            if ($this->entryTime && !$this->exitTime) {
                $this->status = 'exited';
            } elseif ($this->entryTime && $this->exitTime) {
                $this->status = 'completed';
            } else {
                $this->status = 'pending';
            }
        }

        $this->branches = Branch::where('is_active', true)
            ->select('id', 'name', 'latitude', 'longitude', 'geofencing_radius', 'address')
            ->get()
            ->toArray();

        $this->deviceInfo = [
            'userAgent' => request()->userAgent(),
            'language' => request()->getPreferredLanguage(),
            'screenResolution' => request()->header('X-Screen-Resolution', 'unknown'),
        ];
    }

    #[On('check-location')]
    public function checkLocation(float $latitude, float $longitude): void
    {
        $nearest = null;
        $minDistance = PHP_INT_MAX;

        foreach ($this->branches as $branch) {
            if (!$branch['latitude'] || !$branch['longitude']) continue;

            $distance = $this->attendanceService->calculateDistance(
                (float) $branch['latitude'],
                (float) $branch['longitude'],
                $latitude,
                $longitude
            );

            if ($distance < $minDistance) {
                $minDistance = $distance;
                $nearest = $branch;
            }
        }

        if ($nearest) {
            $this->nearestBranch = Branch::find($nearest['id']);
            $this->distance = $minDistance;
            $this->selectedBranchId = $nearest['id'];
            $this->withinRange = $minDistance <= ($nearest['geofencing_radius'] ?? 200);
        }
    }

    #[On('qr-scanned')]
    public function qrScanned(string $token): void
    {
        $this->qrToken = $token;
        $this->dispatch('process-attendance');
    }

    #[On('process-attendance')]
    public function processAttendance(): void
    {
        if (!$this->qrToken || !$this->withinRange) {
            $this->message = 'No te encuentras dentro del área autorizada.';
            $this->messageType = 'error';
            return;
        }

        try {
            $token = $this->attendanceService->validateToken($this->qrToken);
            $employee = auth()->user()->employee;

            if (!$employee) {
                $this->message = 'El usuario no está registrado como empleado.';
                $this->messageType = 'error';
                return;
            }

            $type = $this->entryTime ? 'exit' : 'entry';

            $attendance = $this->attendanceService->mark(
                $employee,
                $type,
                $token,
                [
                    'latitude' => request()->input('latitude'),
                    'longitude' => request()->input('longitude'),
                    'distance' => $this->distance,
                    'ip' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]
            );

            if ($type === 'entry') {
                $this->entryTime = $attendance->entry_time?->format('H:i');
                $this->status = 'exited';
                $this->message = 'Entrada registrada correctamente.';
            } else {
                $this->exitTime = $attendance->exit_time?->format('H:i');
                $this->status = 'completed';
                $this->message = 'Salida registrada correctamente.';
            }

            $this->messageType = 'success';
            $this->qrToken = null;
        } catch (\Exception $e) {
            $this->message = $e->getMessage();
            $this->messageType = 'error';
        }
    }

    public function render()
    {
        return view('livewire.attendance-marker')
            ->layout('layouts.app');
    }
}