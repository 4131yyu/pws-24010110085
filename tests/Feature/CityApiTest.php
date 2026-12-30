<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\WilayahHelpers;
use Tests\TestCase;

class CityApiTest extends TestCase
{
    use RefreshDatabase, WilayahHelpers;

    public function test_tanpa_token_semua_endpoint_wilayah_dibalas_401(): void
    {
        $city = $this->buatCity();
        $district = $this->buatDistrict($city);

        $this->getJson('/api/cities')->assertUnauthorized();
        $this->getJson("/api/cities/{$city->id}")->assertUnauthorized();
        $this->getJson("/api/provinces/{$city->province_id}/cities")->assertUnauthorized();
        $this->getJson("/api/cities/{$city->id}/districts")->assertUnauthorized();
        $this->getJson('/api/districts')->assertUnauthorized();
        $this->getJson("/api/districts/{$district->id}")->assertUnauthorized();
        $this->postJson('/api/cities', [])->assertUnauthorized();
    }

    public function test_user_biasa_boleh_membaca_tetapi_tidak_boleh_menulis_city(): void
    {
        $city = $this->buatCity();
        $this->loginSebagai('user');

        $this->getJson('/api/cities')->assertOk();

        $this->postJson('/api/cities', [
            'province_id' => $city->province_id, 'code' => 'XX.99', 'name' => 'Kota Baru',
        ])->assertForbidden();

        $this->assertDatabaseCount('cities', 1);
    }

    public function test_operator_boleh_menambah_mengubah_dan_menghapus_city(): void
    {
        $province = $this->buatProvince();
        $this->loginSebagai('operator');

        $id = $this->postJson('/api/cities', [
            'province_id' => $province->id, 'code' => 'XX.10', 'name' => 'Kota Operator',
        ])->assertCreated()->json('data.id');

        $this->patchJson("/api/cities/{$id}", ['name' => 'Nama Baru'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Nama Baru')
            ->assertJsonPath('data.code', 'XX.10');

        $this->deleteJson("/api/cities/{$id}")->assertNoContent();
        $this->assertSoftDeleted('cities', ['id' => $id]);
    }

    public function test_operator_tidak_boleh_menulis_province(): void
    {
        $this->loginSebagai('operator');

        $this->postJson('/api/provinces', ['code' => 'ZZ', 'name' => 'Coba'])
            ->assertForbidden();
    }

    public function test_hapus_city_yang_masih_punya_district_dibalas_409(): void
    {
        $city = $this->buatCity();
        $this->buatDistrict($city);
        $this->loginSebagai('admin');

        $this->deleteJson("/api/cities/{$city->id}")
            ->assertStatus(409)
            ->assertJsonPath('message', 'City still has districts.');

        $this->assertNotSoftDeleted('cities', ['id' => $city->id]);
    }

    public function test_hapus_province_yang_masih_punya_city_dibalas_409(): void
    {
        $city = $this->buatCity();
        $this->loginSebagai('admin');

        $this->deleteJson("/api/provinces/{$city->province_id}")
            ->assertStatus(409)
            ->assertJsonPath('message', 'Province still has cities.');

        $this->assertNotSoftDeleted('provinces', ['id' => $city->province_id]);
    }

    public function test_daftar_city_berpaginasi_dan_urut_berdasarkan_code(): void
    {
        $province = $this->buatProvince();
        $this->buatCity($province, 'XX.30');
        $this->buatCity($province, 'XX.10');
        $this->buatCity($province, 'XX.20');
        $this->loginSebagai('user');

        $this->getJson('/api/cities')
            ->assertOk()
            ->assertJsonPath('data.0.code', 'XX.10')
            ->assertJsonPath('data.2.code', 'XX.30')
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('meta.total', 3);
    }

    public function test_put_wajib_lengkap_dan_patch_boleh_sebagian(): void
    {
        $city = $this->buatCity();
        $this->loginSebagai('operator');

        $this->putJson("/api/cities/{$city->id}", ['name' => 'Saja'])
            ->assertUnprocessable();

        $this->patchJson("/api/cities/{$city->id}", ['name' => 'Saja'])
            ->assertOk();
    }
}