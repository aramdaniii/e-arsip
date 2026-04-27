<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $adminRole = Role::where('name', 'admin')->first();
        $anggotaRole = Role::where('name', 'anggota')->first();

        if (!$adminRole || !$anggotaRole) {
            $this->command->error('Roles not found. Please run RoleSeeder first.');
            return;
        }

        // Get all permissions
        $allPermissions = Permission::all();

        // Assign all permissions to admin role
        $adminRole->givePermissionTo($allPermissions);

        // Assign only Surat permissions to anggota role
        $suratPermissions = Permission::where('name', 'like', 'surat_%')->get();
        $anggotaRole->givePermissionTo($suratPermissions);

        $this->command->info('Permissions assigned to roles successfully.');
        $this->command->info('Admin role: All permissions');
        $this->command->info('Anggota role: Surat permissions only');
    }
}
