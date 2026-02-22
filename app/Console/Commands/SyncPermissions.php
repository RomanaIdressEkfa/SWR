<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

class SyncPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-permissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync roles and permissions for the application';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting permission sync...');

        // 1. Define all permissions
        $permissions = [
            // Dashboard
            ['name' => 'View Dashboard', 'slug' => 'view-dashboard'],
            
            // Management
            ['name' => 'Manage Products', 'slug' => 'manage-products'],
            ['name' => 'Manage Orders', 'slug' => 'manage-orders'],
            ['name' => 'Manage Users', 'slug' => 'manage-users'],
            ['name' => 'Manage Roles', 'slug' => 'manage-roles'],
            ['name' => 'Manage Settings', 'slug' => 'manage-settings'],
            
            // Views
            ['name' => 'View Reports', 'slug' => 'view-reports'],
            ['name' => 'View Customers', 'slug' => 'view-customers'],
            
            // Granular Product Permissions
            ['name' => 'View Products', 'slug' => 'products.view'],
            ['name' => 'Create Products', 'slug' => 'products.create'],
            ['name' => 'Edit Products', 'slug' => 'products.edit'],
            ['name' => 'Delete Products', 'slug' => 'products.delete'],
            
            // Purchase Price
            ['name' => 'View Purchase Price', 'slug' => 'products.purchase_price.show'],
            ['name' => 'Edit Purchase Price', 'slug' => 'products.purchase_price.edit'],
        ];

        // 2. Clean up old/conflicting permissions if they exist
        // We know 'view-purchase-price' was replaced by 'products.purchase_price.show'
        $deleted = Permission::where('slug', 'view-purchase-price')->delete();
        if ($deleted) {
            $this->info('Removed deprecated permission: view-purchase-price');
        }

        // 3. Create or Update Permissions
        $bar = $this->output->createProgressBar(count($permissions));
        $bar->start();

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission['slug']], 
                ['name' => $permission['name']]
            );
            $bar->advance();
        }
        $bar->finish();
        $this->newLine();
        $this->info('Permissions synced successfully.');

        // 4. Ensure Roles Exist
        $adminRole = Role::updateOrCreate(['slug' => 'admin'], [
            'name' => 'Administrator',
            'description' => 'Full access to everything'
        ]);

        $staffRole = Role::updateOrCreate(['slug' => 'employee'], [
            'name' => 'Staff',
            'description' => 'Limited access to management'
        ]);

        // 5. Assign Permissions to Admin (All)
        $allPermissions = Permission::all();
        $adminRole->permissions()->sync($allPermissions->pluck('id'));
        $this->info("Assigned {$allPermissions->count()} permissions to Admin role.");

        // 6. Assign Permissions to Employee (Specific)
        $staffPermissionSlugs = [
            'view-dashboard', 
            'manage-products', 
            'manage-orders',
            'products.view',
            'products.create',
            'products.edit'
        ];
        
        $staffPermissions = Permission::whereIn('slug', $staffPermissionSlugs)->get();
        $staffRole->permissions()->sync($staffPermissions->pluck('id'));
        $this->info("Assigned {$staffPermissions->count()} permissions to Employee role.");

        // 7. Ensure Admin User has Admin Role
        $adminUsers = User::where('role', 'admin')->get();
        foreach ($adminUsers as $user) {
            if (!$user->roles->contains($adminRole->id)) {
                $user->roles()->attach($adminRole->id);
                $this->info("Assigned Admin role to user: {$user->email}");
            }
        }

        $this->info('Sync completed successfully!');
    }
}
