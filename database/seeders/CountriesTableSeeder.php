<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('countries')->insert([
            'name' => 'Indonesia',
            'currency' => 'IDR', // Assuming 'IDR' is the currency code for Indonesia
            'remarks' => 'Added by seeder'
        ]);
    }
}
