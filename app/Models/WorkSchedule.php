<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkSchedule extends Model
{
    use HasFactory;

    protected $table = 'schedules';

    protected $fillable = [
        'organization_id',
        'name',
        'monday_entry',
        'monday_exit',
        'tuesday_entry',
        'tuesday_exit',
        'wednesday_entry',
        'wednesday_exit',
        'thursday_entry',
        'thursday_exit',
        'friday_entry',
        'friday_exit',
        'saturday_entry',
        'saturday_exit',
        'sunday_entry',
        'sunday_exit',
        'tolerance_minutes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tolerance_minutes' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'schedule_id');
    }
}
