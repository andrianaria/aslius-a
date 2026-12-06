<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $provinceCities = [
            'Nanggroe Aceh Darussalam' => ['Banda Aceh', 'Lhokseumawe', 'Sabang', 'Langsa'],
            'Sumatera Utara' => ['Medan', 'Binjai', 'Tebing Tinggi', 'Pematangsiantar'],
            'Sumatera Selatan' => ['Palembang', 'Prabumulih', 'Pagar Alam', 'Lubuklinggau'],
            'Sumatera Barat' => ['Padang', 'Bukittinggi', 'Payakumbuh', 'Sawahlunto'],
            'Bengkulu' => ['Bengkulu'],
            'Riau' => ['Pekanbaru', 'Dumai'],
            'Kepulauan Riau' => ['Tanjung Pinang', 'Batam'],
            'Jambi' => ['Jambi', 'Sungai Penuh'],
            'Lampung' => ['Bandar Lampung', 'Metro'],
            'Bangka Belitung' => ['Pangkal Pinang'],
            'Kalimantan Barat' => ['Pontianak', 'Singkawang'],
            'Kalimantan Timur' => ['Samarinda', 'Balikpapan', 'Bontang'],
            'Kalimantan Selatan' => ['Banjarbaru', 'Banjarmasin'],
            'Kalimantan Tengah' => ['Palangkaraya'],
            'Kalimantan Utara' => ['Tanjung Selor', 'Tarakan'],
            'Banten' => ['Serang', 'Tangerang', 'Cilegon'],
            'DKI Jakarta' => ['Jakarta Timur', 'Jakarta Selatan', 'Jakarta Barat', 'Jakarta Utara', 'Jakarta Pusat'],
            'Jawa Barat' => ['Bandung', 'Bekasi', 'Depok', 'Cimahi', 'Bogor'],
            'Jawa Tengah' => ['Semarang', 'Surakarta', 'Tegal', 'Magelang'],
            'Daerah Istimewa Yogyakarta' => ['Yogyakarta'],
            'Jawa Timur' => ['Surabaya', 'Malang', 'Kediri', 'Blitar'],
            'Bali' => ['Denpasar'],
            'Nusa Tenggara Timur' => ['Kupang', 'Maumere'],
            'Nusa Tenggara Barat' => ['Mataram'],
            'Gorontalo' => ['Gorontalo'],
            'Sulawesi Barat' => ['Mamuju'],
            'Sulawesi Tengah' => ['Palu'],
            'Sulawesi Utara' => ['Manado', 'Bitung'],
            'Sulawesi Tenggara' => ['Kendari', 'Bau-Bau'],
            'Sulawesi Selatan' => ['Makassar', 'Palopo', 'Parepare'],
            'Maluku Utara' => ['Sofifi', 'Ternate'],
            'Maluku' => ['Ambon'],
            'Papua Barat' => ['Manokwari', 'Sorong'],
            'Papua' => ['Jayapura', 'Merauke'],
            'Papua Tengah' => ['Nabire'],
            'Papua Pegunungan' => ['Jayawijaya'],
            'Papua Selatan' => ['Merauke'],
            'Papua Barat Daya' => ['Sorong']
        ];

        foreach ($provinceCities as $provinceName => $cities) {
            $provinceId = DB::table('provinces')->where('name', $provinceName)->first()->id;

            $cityData = array_map(function ($cityName) use ($provinceId) {
                return ['name' => $cityName, 'province_id' => $provinceId];
            }, $cities);

            DB::table('cities')->insert($cityData);
        }
    }
}
