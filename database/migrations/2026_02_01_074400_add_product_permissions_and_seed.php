<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Permission;
use App\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $permissions = [
            [
                'name' => 'View Products',
                'slug' => 'products.view',
                'description' => 'Can view products list and details'
            ],
            [
                'name' => 'Create Products',
                'slug' => 'products.create',
                'description' => 'Can create new products'
            ],
            [
                'name' => 'Edit Products',
                'slug' => 'products.edit',
                'description' => 'Can edit existing products'
            ],
            [
                'name' => 'Delete Products',
                'slug' => 'products.delete',
                'description' => 'Can delete products'
            ],
            [
                'name' => 'View Purchase Price',
                'slug' => 'products.purchase_price.show',
                'description' => 'Can view product purchase price'
            ],
            [
                'name' => 'Edit Purchase Price',
                'slug' => 'products.purchase_price.edit',
                'description' => 'Can edit product purchase price'
            ],
        ];

        foreach ($permissions as $permission) {
            // Check if permission exists by slug
            $perm = Permission::where('slug', $permission['slug'])->first();

            if (!$perm) {
                // Check if permission exists by name
                $permByName = Permission::where('name', $permission['name'])->first();
                if ($permByName) {
                    // Update the slug of the existing permission
                    $permByName->update(['slug' => $permission['slug'], 'description' => $permission['description']]);
                    $perm = $permByName;
                } else {
                    // Create new permission
                    $perm = Permission::create([
                        'slug' => $permission['slug'],
                        'name' => $permission['name'],
                        'description' => $permission['description']
                    ]);
                }
            } else {
                // Update description/name if needed
                 $perm->update([
                    'name' => $permission['name'],
                    'description' => $permission['description']
                ]);
            }
        }

        // Assign all permissions to Admin
        $adminRole = Role::where('slug', 'admin')->first();
        if ($adminRole) {
            $allPermissions = Permission::whereIn('slug', array_column($permissions, 'slug'))->get();
            $adminRole->permissions()->syncWithoutDetaching($allPermissions->pluck('id'));
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We usually don't delete permissions in down() as they might be used elsewhere,
        // but for strict reversibility we could.
        // For now, we'll leave them as they are safe to keep.
    }
};
