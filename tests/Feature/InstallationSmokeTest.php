<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstallationSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seed_creates_initial_users_and_roles(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', '=', 'admin@msaautomotriz.com')->first();
        $employee = User::query()->where('email', '=', 'empleado@msaautomotriz.com')->first();

        $this->assertNotNull($admin);
        $this->assertTrue($admin->hasRole('super_admin'));

        $this->assertNotNull($employee);
        $this->assertTrue($employee->hasRole('empleado'));
    }
}