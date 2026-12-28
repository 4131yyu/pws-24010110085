<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DistrictSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kabupaten Bintan
        $bintan = City::where('code', '21.01')->firstOrFail();

        District::create(['city_id' => $bintan->id, 'code' => '21.01.04', 'name' => 'Gunung Kijang']);
        District::create(['city_id' => $bintan->id, 'code' => '21.01.06', 'name' => 'Bintan Timur']);
        
        // Kabupaten Karimun
        $karimun = City::where('code', '21.02')->firstOrFail();

        District::create(['city_id' => $karimun->id, 'code' => '21.02.01', 'name' => 'Moro']);
        District::create(['city_id' => $karimun->id, 'code' => '21.02.02', 'name' => 'Kundur']);
        
        // Kabupaten Natuna
        $natuna = City::where('code', '21.03')->firstOrFail();

        District::create(['city_id' => $natuna->id, 'code' => '21.03.04', 'name' => 'Midai']);
        District::create(['city_id' => $natuna->id, 'code' => '21.03.05', 'name' => 'Bunguran Barat']);
        
        // Kabupaten Lingga
        $lingga = City::where('code', '21.04')->firstOrFail();

        District::create(['city_id' => $lingga->id, 'code' => '21.04.01', 'name' => 'Singkep']);
        District::create(['city_id' => $lingga->id, 'code' => '21.04.02', 'name' => 'Lingga']);
    }
}
