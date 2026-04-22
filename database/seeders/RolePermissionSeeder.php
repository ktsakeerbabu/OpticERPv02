<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Roles
        $roles = ['Admin', 'Supervisor', 'User'];
        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role]);
        }

        // Permissions
        $modules = [
            'Edit Company Details',
            'Login Security',
            'Table Group',
            'Currency Master',
            'Address Book',
            'Sales Module',
            'Inventory Module',
            'Accounting Module',
            'Employee Management',
            'Reports Access'
        ];

        foreach ($modules as $module) {
            Permission::updateOrCreate(['module_name' => $module]);
        }
    }
}
