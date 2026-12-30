<?php

namespace Tests\Concerns;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\User;

trait WilayahHelpers
{
    protected function buatProvince(string $code = 'PU1'): Province
    {
        return Province::create(['code' => $code, 'name' => 'Provinsi Uji '.$code]);
    }

    protected function buatCity(?Province $province = null, string $code = 'XX.01'): City
    {
        $province ??= $this->buatProvince();

        return City::create([
            'province_id' => $province->id, 'code' => $code, 'name' => 'Kota '.$code,
        ]);
    }

    protected function buatDistrict(?City $city = null, string $code = 'XX.01.01'): District
    {
        $city ??= $this->buatCity();

        return District::create([
            'city_id' => $city->id, 'code' => $code, 'name' => 'Kecamatan '.$code,
        ]);
    }

    /** Login sebagai user dengan peran tertentu (guard api). */
    protected function loginSebagai(string $role): User
    {
        $user = User::factory()->create(['role' => $role]);
        $this->actingAs($user, 'api');

        return $user;
    }
}