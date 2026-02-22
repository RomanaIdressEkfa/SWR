<?php

namespace App\Console\Commands;

use App\Models\Color;
use App\Models\ProductVariant;
use App\Models\Size;
use Illuminate\Console\Command;

class PopulateAttributesFromVariants extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attributes:populate-from-variants';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Populate Color and Size tables from existing ProductVariant data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting population of Color and Size tables...');

        // 1. Get all unique colors from ProductVariant
        $colors = ProductVariant::whereNotNull('color')
            ->where('color', '!=', '')
            ->distinct()
            ->pluck('color');

        $this->info("Found " . count($colors) . " unique colors.");

        foreach ($colors as $colorName) {
            $colorName = trim($colorName);
            if (empty($colorName)) continue;

            $color = Color::firstOrCreate(['name' => $colorName]);
            if ($color->wasRecentlyCreated) {
                $this->info("Created Color: {$colorName}");
            }
        }

        // 2. Get all unique sizes from ProductVariant
        $sizes = ProductVariant::whereNotNull('size')
            ->where('size', '!=', '')
            ->distinct()
            ->pluck('size');

        $this->info("Found " . count($sizes) . " unique sizes.");

        foreach ($sizes as $sizeName) {
            $sizeName = trim($sizeName);
            if (empty($sizeName)) continue;

            $size = Size::firstOrCreate(['name' => $sizeName]);
            if ($size->wasRecentlyCreated) {
                $this->info("Created Size: {$sizeName}");
            }
        }

        $this->info('Attribute population completed.');
    }
}
