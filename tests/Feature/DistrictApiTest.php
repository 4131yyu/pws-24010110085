<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\WilayahHelpers;
use Tests\TestCase;

class DistrictApiTest extends TestCase
{
    use RefreshDatabase, WilayahHelpers;

    public function test_user_biasa_tidak_boleh_menulis_district(): void
    {
        $city = $this->buatCity();
        $this->loginSebagai('user');

        $this->postJson('/api/districts', [
            'city_id' => $city->id, 'code' => 'XX.01.05', 'name' => 'Selaparang',
        ])->assertForbidden();

        $this->assertDatabaseCount('districts', 0);
    }

    public function test_operator_menambah_district_dan_city_id_harus_valid(): void
    {
        $city = $this->buatCity();
        $this->loginSebagai('operator');

        $this->postJson('/api/districts', [
            'city_id' => $city->id, 'code' => 'XX.01.05', 'name' => 'Selaparang',
        ])->assertCreated();

        $this->postJson('/api/districts', [
            'city_id' => 99999, 'code' => 'XX.01.06', 'name' => 'Tanpa Induk',
        ])->assertUnprocessable()->assertJsonValidationErrors('city_id');
    }

    public function test_daftar_district_per_city_dibalas_404_jika_city_tidak_ada(): void
    {
        $this->loginSebagai('user');

        $this->getJson('/api/cities/99999/districts')
            ->assertNotFound()
            ->assertJsonPath('message', 'Data not found.');
    }
}