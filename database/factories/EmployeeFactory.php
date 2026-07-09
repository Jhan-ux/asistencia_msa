<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Employee;
use App\Models\Organization;
use App\Models\Branch;
use App\Models\WorkSchedule;
use App\Models\User;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'organization_id' => Organization::factory(),
            'branch_id' => Branch::factory(),
            'schedule_id' => WorkSchedule::factory(),
            'code' => 'EMP-' . fake()->unique()->numberBetween(100, 999),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'document' => fake()->unique()->numerify('##########'),
            'phone' => fake()->phoneNumber(),
            'position' => fake()->jobTitle(),
            'department' => fake()->randomElement(['Ventas', 'Taller', 'Administración', 'RRHH', 'Contabilidad']),
            'hire_date' => fake()->dateTimeBetween('-5 years', 'now'),
            'is_remote' => fake()->boolean(20),
            'is_active' => true,
        ];
    }
}
