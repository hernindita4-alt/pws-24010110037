<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'PBD')->firstOrFail();

        $cities = [
            ['code' => '96.01', 'name' => 'Kabupaten Sorong'],
            ['code' => '96.02', 'name' => 'Kabupaten Sorong Selatan'],
            ['code' => '96.03', 'name' => 'Kabupaten Raja Ampat'],
            ['code' => '96.04', 'name' => 'Kabupaten Tambrauw'],
            ['code' => '96.05', 'name' => 'Kabupaten Maybrat'],
            ['code' => '96.71', 'name' => 'Kota Sorong'],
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