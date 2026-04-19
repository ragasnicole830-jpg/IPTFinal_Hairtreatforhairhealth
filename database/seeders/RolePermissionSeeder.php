<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'view appointments',
            'create appointments',
            'edit appointments',
            'delete appointments',
            'manage services',
            'manage products',
            'manage customers',
            'view reports',
            'generate reports',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $staff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $customer = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        $admin->syncPermissions(Permission::all());
        $staff->syncPermissions([
            'view appointments',
            'create appointments',
            'edit appointments',
            'manage customers',
            'view reports',
            'generate reports',
            'manage services',
        ]);
        $customer->syncPermissions([
            'view appointments',
            'create appointments',
        ]);

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@hairtreat.com'],
            [
                'name' => 'Admin User',
                'password' => 'password123',
            ]
        );
        $adminUser->syncRoles([$admin]);

        $staffUser = User::firstOrCreate(
            ['email' => 'staff@hairtreat.com'],
            [
                'name' => 'Staff User',
                'password' => 'password123',
            ]
        );
        $staffUser->syncRoles([$staff]);

        $customerUser = User::firstOrCreate(
            ['email' => 'customer@hairtreat.com'],
            [
                'name' => 'John Doe',
                'password' => 'password123',
            ]
        );
        $customerUser->syncRoles([$customer]);

        Customer::firstOrCreate(
            ['user_id' => $customerUser->id],
            [
                'loyalty_points' => 100,
                'preferred_hairstylist' => 'Maria',
                'notes' => 'Regular customer',
            ]
        );
    }
}
