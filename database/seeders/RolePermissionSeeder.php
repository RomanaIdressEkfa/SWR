<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cleanup old conflicting permissions to avoid unique name constraints
        \App\Models\Permission::where('slug', 'view-purchase-price')->delete();

        $permissions = [
            ['name' => 'View Dashboard', 'slug' => 'view-dashboard'],
            ['name' => 'Manage Products', 'slug' => 'manage-products'],
            ['name' => 'Manage Orders', 'slug' => 'manage-orders'],
            ['name' => 'Manage Users', 'slug' => 'manage-users'],
            ['name' => 'Manage Roles', 'slug' => 'manage-roles'],
            ['name' => 'View Reports', 'slug' => 'view-reports'],
            ['name' => 'Manage Settings', 'slug' => 'manage-settings'],
            ['name' => 'View Customers', 'slug' => 'view-customers'],

            // Granular product permissions
            ['name' => 'View Products', 'slug' => 'products.view'],
            ['name' => 'Create Products', 'slug' => 'products.create'],
            ['name' => 'Edit Products', 'slug' => 'products.edit'],
            ['name' => 'Delete Products', 'slug' => 'products.delete'],
            ['name' => 'View Purchase Price', 'slug' => 'products.purchase_price.show'],
            ['name' => 'Edit Purchase Price', 'slug' => 'products.purchase_price.edit'],
        ];

        foreach ($permissions as $permission) {
            \App\Models\Permission::updateOrCreate(['slug' => $permission['slug']], $permission);
        }

        $adminRole = \App\Models\Role::updateOrCreate(['slug' => 'admin'], [
            'name' => 'Administrator',
            'description' => 'Full access to everything'
        ]);

        $staffRole = \App\Models\Role::updateOrCreate(['slug' => 'employee'], [
            'name' => 'Staff',
            'description' => 'Limited access to management'
        ]);

        // Assign all permissions to admin
        $allPermissions = \App\Models\Permission::all();
        $adminRole->permissions()->sync($allPermissions->pluck('id'));

        // Assign limited permissions to staff
        $staffPermissions = \App\Models\Permission::whereIn('slug', [
            'view-dashboard',
            'manage-products',
            'manage-orders',
            'products.view',
            'products.create',
            'products.edit'
        ])->get();
        $staffRole->permissions()->sync($staffPermissions->pluck('id'));

        // Assign Admin role to the first admin user
        $adminUser = \App\Models\User::where('role', \App\Models\User::ROLE_ADMIN)->first();
        if ($adminUser) {
            $adminUser->roles()->sync([$adminRole->id]);
        }
    }
}
