<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        // Preserve the two warehouse IDs expected by existing business logic.
        foreach ([1 => 'Demo Origin', 2 => 'Demo Destination'] as $id => $name) {
            Warehouse::create([
                'id' => $id,
                'merchant_id' => 1,
                'name' => $name,
                'slug' => $id === 1 ? 'demo-origin' : 'demo-destination',
                'address' => '',
                'pic_name' => '',
                'phone' => '',
            ]);
        }
    }
}
