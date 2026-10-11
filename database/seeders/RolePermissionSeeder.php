<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::firstOrCreate(['name' => 'create blog']);
        Permission::firstOrCreate(['name' => 'view blog']);
        Permission::firstOrCreate(['name' => 'enroll blog']);

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $instructor = Role::firstOrCreate(['name' => 'instructor']);
        $visitor = Role::firstOrCreate(['name' => 'visitor']);

        $admin->givePermissionTo([
            'create blog',
            'view blog',
            'enroll blog',
        ]);

        $instructor->givePermissionTo([
            'create blog',
            'view blog',
        ]);

        $visitor->givePermissionTo([
            'view blog',
            'enroll blog',
        ]);
    }
}
