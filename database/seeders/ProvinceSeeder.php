<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        Province::updateOrCreate(
            ['code' => 'NTB'],
            ['name' => 'Nusa Tenggara Barat']
        );

        Province::updateOrCreate(
            ['code' => 'NTT'],
            ['name' => 'Nusa Tenggara Timur']
        );

        Province::updateOrCreate(
            ['code' => 'BLI'],
            ['name' => 'Bali']
        );

        Province::updateOrCreate(
            ['code' => 'PBD'],
            ['name' => 'Papua Barat Daya']
        );
    }
}