<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\District;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'city_code' => '62.01',
                'districts' => [
                    ['code' => '62.01.01', 'name' => 'Arut Selatan'],
                    ['code' => '62.01.02', 'name' => 'Kumai'],
                ],
            ],
            [
                'city_code' => '62.02',
                'districts' => [
                    ['code' => '62.02.01', 'name' => 'Mentawa Baru Ketapang'],
                    ['code' => '62.02.02', 'name' => 'Baamang'],
                ],
            ],
            [
                'city_code' => '62.03',
                'districts' => [
                    ['code' => '62.03.01', 'name' => 'Selat'],
                    ['code' => '62.03.02', 'name' => 'Basarang'],
                ],
            ],
            [
                'city_code' => '62.04',
                'districts' => [
                    ['code' => '62.04.01', 'name' => 'Dusun Selatan'],
                    ['code' => '62.04.02', 'name' => 'Dusun Utara'],
                ],
            ],
        ];

        foreach ($data as $item) {
            $city = City::where('code', $item['city_code'])->firstOrFail();

            foreach ($item['districts'] as $district) {
                District::updateOrCreate(
                    ['code' => $district['code']],
                    [
                        'city_id' => $city->id,
                        'name' => $district['name'],
                    ]
                );
            }
        }
    }
}