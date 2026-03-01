<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\VillageData;

class VillageDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        VillageData::truncate();

        VillageData::create([
            'village_name' => 'Desa Sekar',
            'district' => 'Kecamatan Sekar',
            'regency' => 'Kabupaten Sekar',
            'province' => 'Jawa Timur',
            'postal_code' => '12345',
            'population' => 5230,
            'number_of_households' => 1245,
            'number_of_hamlets' => 5,
            'number_of_umkm' => 87,
            'head_village_name' => 'Bapak Suryoto, S.Pd',
            'established_year' => 1945,
            'description' => 'Desa Sekar adalah sebuah desa yang terletak di wilayah Jawa Timur dengan potensi pertanian dan kerajinan yang cukup baik.',
        ]);
    }
}
