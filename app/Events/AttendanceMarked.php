<?php

namespace App\Events;

use App\Models\Attendance;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AttendanceMarked implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Attendance $attendance
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('attendance.' . $this->attendance->organization_id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'employee' => $this->attendance->employee?->fullName,
            'type' => $this->attendance->entry_time && !$this->attendance->exit_time ? 'entry' : 'exit',
            'status' => $this->attendance->status,
            'timestamp' => now()->toIso8601String(),
        ];
    }
}