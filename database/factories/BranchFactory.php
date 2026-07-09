<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Branch;
use App\Models\Organization;

class BranchFactory extends Factory
{
    protected $model = Branch::class;

    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'name' => fake()->randomElement(['Sede Principal', 'Sucursal Norte', 'Sucursal Sur', 'Bodega Central']),
            'code' => fake()->unique()->numerify('BR-###'),
            'address' => fake()->address(),
            'latitude' => fake()->latitude(-2.3, -1.9),
            'longitude' => fake()->longitude(-80.0, -79.8),
            'geofencing_radius' => 200,
            'is_active' => true,
        ];
    }
}
