<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\AttendanceToken;
use Illuminate\Database\Seeder;
use App\Models\Organization;
use App\Models\Branch;
use App\Models\User;
use App\Models\Employee;
use App\Models\WorkSchedule;
use App\Models\Holiday;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->call(RoleSeeder::class);

        $org = Organization::create([
            'name' => 'MSA Automotriz',
            'slug' => 'msa-automotriz',
            'legal_name' => 'MSA Automotriz S.A.',
            'ruc' => '0999999999001',
            'address' => 'Av. Principal 123, Guayaquil, Ecuador',
            'phone' => '+593 4 123 4567',
            'email' => 'info@msaautomotriz.com',
            'logo' => 'images/logo-default.svg',
            'settings' => [
                'timezone' => 'America/Lima',
                'tolerance_entry' => 5,
                'tolerance_exit' => 5,
                'geofencing_radius' => 200,
                'qr' => [
                    'enabled' => true,
                    'ttl_seconds' => 30,
                ],
                'gps' => [
                    'enabled' => true,
                    'radius_meters' => 200,
                ],
                'notifications' => [
                    'enabled' => true,
                    'email' => true,
                    'push' => false,
                ],
            ],
        ]);

        $branch = Branch::create([
            'organization_id' => $org->id,
            'name' => 'Sede Principal',
            'code' => 'HQ-01',
            'address' => 'Av. Principal 123, Lima',
            'latitude' => -2.189412,
            'longitude' => -79.889066,
            'geofencing_radius' => 200,
            'timezone' => 'America/Lima',
        ]);

        $schedule = WorkSchedule::create([
            'organization_id' => $org->id,
            'name' => 'Horario Administrativo',
            'monday_entry' => '08:00:00',
            'monday_exit' => '17:00:00',
            'tuesday_entry' => '08:00:00',
            'tuesday_exit' => '17:00:00',
            'wednesday_entry' => '08:00:00',
            'wednesday_exit' => '17:00:00',
            'thursday_entry' => '08:00:00',
            'thursday_exit' => '17:00:00',
            'friday_entry' => '08:00:00',
            'friday_exit' => '17:00:00',
            'tolerance_minutes' => 5,
        ]);

        Holiday::create([
            'organization_id' => $org->id,
            'name' => 'Día del Trabajo',
            'date' => now()->year . '-05-01',
            'is_recurring' => true,
            'type' => 'national',
        ]);

        Announcement::create([
            'organization_id' => $org->id,
            'title' => 'Bienvenido al sistema de asistencia',
            'content' => 'Sistema inicial configurado con roles, permisos, QR y GPS habilitados.',
            'target_roles' => ['super_admin', 'admin', 'rh', 'supervisor', 'empleado'],
            'publish_at' => now(),
            'expire_at' => now()->addMonths(12),
            'is_active' => true,
        ]);

        AttendanceToken::create([
            'organization_id' => $org->id,
            'branch_id' => $branch->id,
            'token' => hash('sha256', $org->slug . '-initial-qr-token'),
            'expires_at' => now()->addMinutes(30),
            'is_active' => true,
        ]);

        $adminUser = User::create([
            'organization_id' => $org->id,
            'name' => 'Administrador MSA',
            'email' => 'admin@msaautomotriz.com',
            'password' => Hash::make('Admin123*'),
            'email_verified_at' => now(),
        ]);

        Employee::create([
            'user_id' => $adminUser->id,
            'organization_id' => $org->id,
            'branch_id' => $branch->id,
            'schedule_id' => $schedule->id,
            'code' => 'EMP-001',
            'first_name' => 'Administrador',
            'last_name' => 'MSA',
            'document' => '0999999999',
            'position' => 'Administrador del Sistema',
            'department' => 'Tecnología',
            'hire_date' => now()->subYears(2),
            'is_remote' => false,
            'is_active' => true,
        ]);

        $employeeUser = User::create([
            'organization_id' => $org->id,
            'name' => 'Usuario Prueba',
            'email' => 'empleado@msaautomotriz.com',
            'password' => Hash::make('User123*'),
            'email_verified_at' => now(),
        ]);

        Employee::create([
            'user_id' => $employeeUser->id,
            'organization_id' => $org->id,
            'branch_id' => $branch->id,
            'schedule_id' => $schedule->id,
            'code' => 'EMP-002',
            'first_name' => 'Usuario',
            'last_name' => 'Prueba',
            'document' => '0999999998',
            'position' => 'Asistente Administrativo',
            'department' => 'Operaciones',
            'hire_date' => now()->subMonths(6),
            'is_remote' => false,
            'is_active' => true,
        ]);

        $adminUser->assignRole('super_admin');
        $employeeUser->assignRole('empleado');
    }
}
