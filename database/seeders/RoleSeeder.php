<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $roles = [
            'super_admin',
            'admin',
            'rh',
            'supervisor',
            'empleado',
        ];

        foreach ($roles as $name) {
            Role::findOrCreate($name, 'web');
        }

        $permissions = [
            'view organizations',
            'create organizations',
            'edit organizations',
            'delete organizations',
            'view branches',
            'create branches',
            'edit branches',
            'delete branches',
            'view employees',
            'create employees',
            'edit employees',
            'delete employees',
            'view schedules',
            'create schedules',
            'edit schedules',
            'delete schedules',
            'view attendances',
            'mark attendance',
            'export reports',
            'view announcements',
            'manage announcements',
            'view holidays',
            'manage holidays',
            'view audit logs',
        ];

        foreach ($permissions as $name) {
            Permission::findOrCreate($name, 'web');
        }

        Role::findByName('super_admin')->syncPermissions($permissions);
        Role::findByName('admin')->syncPermissions([
            'view branches', 'create branches', 'edit branches', 'delete branches',
            'view employees', 'create employees', 'edit employees', 'delete employees',
            'view schedules', 'create schedules', 'edit schedules', 'delete schedules',
            'view attendances', 'export reports',
            'view announcements', 'manage announcements',
            'view holidays', 'manage holidays',
        ]);
        Role::findByName('rh')->syncPermissions([
            'view employees', 'create employees', 'edit employees',
            'view schedules', 'view attendances', 'export reports',
            'view holidays', 'manage holidays',
        ]);
        Role::findByName('supervisor')->syncPermissions([
            'view employees', 'view attendances', 'export reports',
        ]);
        Role::findByName('empleado')->syncPermissions([
            'mark attendance',
        ]);
    }
}
