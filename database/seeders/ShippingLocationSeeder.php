<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ShippingLocation;

class ShippingLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing locations as we are switching to a simplified zone model
        ShippingLocation::truncate();

        $locations = [
            [
                'name' => 'Inside Dhaka',
                'shipping_cost' => 70.00,
                'delivery_days' => 2,
                'is_active' => true
            ],
            [
                'name' => 'Outside Dhaka',
                'shipping_cost' => 120.00,
                'delivery_days' => 5,
                'is_active' => true
            ],
        ];

        foreach ($locations as $location) {
            ShippingLocation::create($location);
        }
    }
}
