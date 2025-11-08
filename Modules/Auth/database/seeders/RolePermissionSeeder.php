<?php

namespace Modules\Auth\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Products
            'view products', 'create products', 'edit products', 'delete products',
            // Sales
            'view sales', 'create sales', 'edit sales', 'delete sales', 'refund sales',
            // Purchases
            'view purchases', 'create purchases', 'edit purchases', 'delete purchases',
            // Stock
            'view stock', 'manage stock',
            // Reports
            'view reports',
            // Settings
            'manage settings',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $superAdmin = Role::create(['name' => 'Super Admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $admin = Role::create(['name' => 'Admin']);
        $admin->givePermissionTo([
            'view products', 'create products', 'edit products', 'delete products',
            'view sales', 'create sales', 'edit sales', 'delete sales', 'refund sales',
            'view purchases', 'create purchases', 'edit purchases', 'delete purchases',
            'view stock', 'manage stock',
            'view reports',
            'manage settings',
        ]);

        $manager = Role::create(['name' => 'Manager']);
        $manager->givePermissionTo([
            'view products', 'create products', 'edit products',
            'view sales', 'create sales', 'edit sales',
            'view purchases', 'create purchases', 'edit purchases',
            'view stock', 'manage stock',
            'view reports',
        ]);

        $staff = Role::create(['name' => 'Staff']);
        $staff->givePermissionTo([
            'view products',
            'view sales', 'create sales',
            'view stock',
        ]);
    }
}
