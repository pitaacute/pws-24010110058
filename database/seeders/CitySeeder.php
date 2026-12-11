<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\Province;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'KALTENG')->firstOrFail();

        $cities = [
            ['code' => '62.01', 'name' => 'Kabupaten Kotawaringin Barat'],
            ['code' => '62.02', 'name' => 'Kabupaten Kotawaringin Timur'],
            ['code' => '62.03', 'name' => 'Kabupaten Kapuas'],
            ['code' => '62.04', 'name' => 'Kabupaten Barito Selatan'],
        ];

        foreach ($cities as $city) {
            City::updateOrCreate(
                ['code' => $city['code']],
                [
                    'province_id' => $province->id,
                    'name' => $city['name'],
                ]
            );
        }
    }
}
