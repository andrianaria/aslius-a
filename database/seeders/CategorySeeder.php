<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'id' => 1,
                'name' => 'Bag',
                'slug' => 'bag',
                'remarks' => 'Bags category',
                'merchant_id' => '1',
            ],
            [
                'id' => 2,
                'name' => 'Shoes',
                'slug' => 'shoes',
                'remarks' => 'Shoes category',
                'merchant_id' => '1',
            ],
            [
                'id' => 3,
                'name' => 'Sneakers',
                'slug' => 'sneakers',
                'remarks' => 'Sneakers category',
                'merchant_id' => '1',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
