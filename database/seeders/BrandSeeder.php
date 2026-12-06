<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Brand::create([
            'id' => 1,
            'name' => 'Demo Brand A',
            'slug' => 'demo-brand-a',
            'remarks' => 'Synthetic sample brand',
            'merchant_id' => 1, // Adjust the merchant_id accordingly
        ]);

        Brand::create([
            'id' => 2,
            'name' => 'Demo Brand B',
            'slug' => 'demo-brand-b',
            'remarks' => 'Synthetic sample brand',
            'merchant_id' => 1, // Adjust the merchant_id accordingly
        ]);

        Brand::create([
            'id' => 3,
            'name' => 'Demo Brand C',
            'slug' => 'demo-brand-c',
            'remarks' => 'Synthetic sample brand',
            'merchant_id' => 1, // Adjust the merchant_id accordingly
        ]);
    }
}
