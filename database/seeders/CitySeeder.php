<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $province = Province::where('code', 'KEPRI')->firstOrFail();

        City::create([
            'province_id' => $province->id, 'code' => '21.01', 'name' => 'Kabupaten Bintan'
        ]);
        City::create([
            'province_id' => $province->id, 'code' => '21.02', 'name' => 'Kabupaten karimun'
        ]);
        City::create([
            'province_id' => $province->id, 'code' => '21.03', 'name' => 'Kabupaten Natuna'
        ]);
        City::create([
            'province_id' => $province->id, 'code' => '21.04', 'name' => 'Kabupaten Lingga'
        ]);
    }
}
