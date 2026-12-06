<?php

namespace Database\Seeders;

use App\Models\Merchant;
use Illuminate\Database\Seeder;

class MerchantSeeder extends Seeder
{
    public function run(): void
    {
        // Synthetic structural fixture; contact fields are intentionally empty.
        Merchant::create([
            'id' => 1,
            'name' => 'Roll&Rock Demo',
            'slug' => 'rollrock-demo',
            'address' => '',
            'email' => '',
            'pic_name' => '',
            'phone' => '',
            'allow_registration' => false,
        ]);
    }
}
