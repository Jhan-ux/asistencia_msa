<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'organization_id',
        'branch_id',
        'date',
        'entry_time',
        'exit_time',
        'entry_latitude',
        'entry_longitude',
        'exit_latitude',
        'exit_longitude',
        'entry_distance',
        'exit_distance',
        'entry_ip',
        'exit_ip',
        'entry_user_agent',
        'exit_user_agent',
        'entry_token',
        'exit_token',
        'status',
        'observations',
        'worked_minutes',
        'late_minutes',
        'early_exit_minutes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'entry_time' => 'datetime',
            'exit_time' => 'datetime',
            'entry_latitude' => 'decimal:8',
            'entry_longitude' => 'decimal:8',
            'exit_latitude' => 'decimal:8',
            'exit_longitude' => 'decimal:8',
            'entry_distance' => 'integer',
            'exit_distance' => 'integer',
            'worked_minutes' => 'integer',
            'late_minutes' => 'integer',
            'early_exit_minutes' => 'integer',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
