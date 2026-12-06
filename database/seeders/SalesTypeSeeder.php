<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SalesType;

class SalesTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Preorder sales type
        SalesType::create([
            'id' => 1,
            'name' => 'Preorder',
            'merchant_id' => 1,
        ]);

        // Create Ready stock sales type
        SalesType::create([
            'id' => 2,
            'name' => 'Ready stock',
            'merchant_id' => 1,
        ]);

        // Create Waiting List sales type
        SalesType::create([
            'id' => 3,
            'name' => 'Waiting list',
            'merchant_id' => 1,
        ]);
    }
}
