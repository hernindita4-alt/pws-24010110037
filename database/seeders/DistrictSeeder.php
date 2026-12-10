<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\District;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            '96.01' => [
                ['code' => '96.01.01', 'name' => 'Aimas'],
                ['code' => '96.01.02', 'name' => 'Salawati'],
            ],
            '96.02' => [
                ['code' => '96.02.01', 'name' => 'Teminabuan'],
                ['code' => '96.02.02', 'name' => 'Wayer'],
            ],
            '96.03' => [
                ['code' => '96.03.01', 'name' => 'Waigeo Barat'],
                ['code' => '96.03.02', 'name' => 'Kota Waisai'],
            ],
            '96.04' => [
                ['code' => '96.04.01', 'name' => 'Moraid'],
                ['code' => '96.04.02', 'name' => 'Sausapor'],
            ],
            '96.05' => [
                ['code' => '96.05.01', 'name' => 'Ayamaru'],
                ['code' => '96.05.02', 'name' => 'Aifat'],
            ],
            '96.71' => [
                ['code' => '96.71.01', 'name' => 'Sorong'],
                ['code' => '96.71.02', 'name' => 'Sorong Timur'],
            ],
        ];

        foreach ($districts as $cityCode => $items) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($items as $item) {
                District::updateOrCreate(
                    ['code' => $item['code']],
                    [
                        'city_id' => $city->id,
                        'name' => $item['name'],
                    ]
                );
            }
        }
    }
}