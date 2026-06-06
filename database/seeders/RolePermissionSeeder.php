<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'appointments.view',
            'appointments.create',
            'appointments.update',
            'appointments.delete',
            'appointments.confirm',
            'patients.view',
            'patients.create',
            'patients.update',
            'patients.delete',
            'services.view',
            'services.create',
            'services.update',
            'services.delete',
            'availability.view',
            'availability.create',
            'availability.update',
            'availability.delete',
            'analytics.view',
            'blog.view',
            'blog.create',
            'blog.update',
            'blog.delete',
            'messages.view',
            'messages.create',
            'messages.update',
            'messages.delete',
            'reviews.view',
            'reviews.create',
            'reviews.update',
            'reviews.delete',
            'finance.view',
            'finance.create',
            'finance.update',
            'finance.delete',
            'settings.manage',
            'users.view',
            'users.create',
            'users.update',
            'users.delete',
            'users.manage',
            'before_after.view',
            'before_after.create',
            'before_after.update',
            'before_after.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $doctorRole = Role::firstOrCreate(['name' => 'doctor', 'guard_name' => 'web']);
        $assistantRole = Role::firstOrCreate(['name' => 'assistant', 'guard_name' => 'web']);

        $doctorRole->syncPermissions($permissions);
        $assistantRole->syncPermissions([]);

        $doctor = User::firstOrCreate(
            ['email' => 'doctor@clinic.test'],
            [
                'name' => 'Doctor Admin',
                'password' => Hash::make('password'),
            ]
        );

        $assistant = User::firstOrCreate(
            ['email' => 'assistant@clinic.test'],
            [
                'name' => 'Assistant User',
                'password' => Hash::make('password'),
            ]
        );

        $doctor->syncRoles([$doctorRole]);
        $assistant->syncRoles([$assistantRole]);
    }
}
