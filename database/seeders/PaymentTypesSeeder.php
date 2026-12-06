<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentTypesSeeder extends Seeder
{
    public function run()
    {
        $paymentTypes = [
            ['name' => 'Transfer', 'merchant_id' => 1],
            ['name' => 'Cash', 'merchant_id' => 1],
            ['name' => 'Shopee', 'merchant_id' => 1],
            ['name' => 'Tokopedia', 'merchant_id' => 1],
        ];

        DB::table('payment_types')->insert($paymentTypes);
    }
}
