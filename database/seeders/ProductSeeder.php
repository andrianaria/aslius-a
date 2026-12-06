<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get category and brand IDs
        $bagCategory = Category::where('slug', 'bag')->first();
        $shoesCategory = Category::where('slug', 'shoes')->first();
        $sneakersCategory = Category::where('slug', 'sneakers')->first();

        $brandA = Brand::where('slug', 'demo-brand-a')->first();
        $brandB = Brand::where('slug', 'demo-brand-b')->first();
        $brandC = Brand::where('slug', 'demo-brand-c')->first();

        // Synthetic sample products; no inventory or commercial records are included.
        Product::create([
            'id' => 1,
            'barcode' => 'PRD001',
            'internal_barcode' => 'DEMO-002',
            'category_id' => $bagCategory->id,
            'brand_id' => $brandA->id,
            'name' => 'Demo Bag',
            'price_ig' => 250.00,
            'is_active' => true,
            'merchant_id' => 1,
        ]);

        Product::create([
            'id' => 2,
            'barcode' => 'PRD002',
            'internal_barcode' => 'DEMO-000',
            'category_id' => $shoesCategory->id,
            'brand_id' => $brandB->id,
            'name' => 'Demo Shoes',
            'price_ig' => 150.00,
            'is_active' => true,
            'merchant_id' => 1,
        ]);

        Product::create([
            'id' => 3,
            'barcode' => 'PRD003',
            'internal_barcode' => 'DEMO-001',
            'category_id' => $sneakersCategory->id,
            'brand_id' => $brandC->id,
            'name' => 'Demo Sneakers',
            'price_ig' => 200.00,
            'is_active' => true,
            'merchant_id' => 1,
        ]);
    }
}
