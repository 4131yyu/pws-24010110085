<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\WilayahHelpers;
use Tests\TestCase;

class RestoreTest extends TestCase
{
    use RefreshDatabase, WilayahHelpers;

    public function test_admin_bisa_memulihkan_city_yang_terhapus(): void
    {
        $city = $this->buatCity();
        $city->delete();
        $this->loginSebagai('admin');

        $this->postJson("/api/cities/{$city->id}/restore")
            ->assertOk()
            ->assertJsonPath('data.id', $city->id);

        $this->assertNotSoftDeleted('cities', ['id' => $city->id]);
    }

    public function test_admin_bisa_memulihkan_district_yang_terhapus(): void
    {
        $district = $this->buatDistrict();
        $district->delete();
        $this->loginSebagai('admin');

        $this->postJson("/api/districts/{$district->id}/restore")
            ->assertOk()
            ->assertJsonPath('data.id', $district->id);

        $this->assertNotSoftDeleted('districts', ['id' => $district->id]);
    }

    public function test_user_dan_operator_tidak_boleh_restore(): void
    {
        $city = $this->buatCity(null, 'XX.01');
        $city->delete();

        $district = $this->buatDistrict($this->buatCity($this->buatProvince('PU2'), 'XX.02'), 'XX.02.01');
        $district->delete();

        foreach (['user', 'operator'] as $role) {
            $this->loginSebagai($role);

            $this->postJson("/api/cities/{$city->id}/restore")->assertForbidden();
            $this->postJson("/api/districts/{$district->id}/restore")->assertForbidden();
        }

        $this->assertSoftDeleted('cities', ['id' => $city->id]);
        $this->assertSoftDeleted('districts', ['id' => $district->id]);
    }

    public function test_restore_data_aktif_atau_tidak_ada_dibalas_404(): void
    {
        $city = $this->buatCity();
        $this->loginSebagai('admin');

        $this->postJson("/api/cities/{$city->id}/restore")
            ->assertNotFound()
            ->assertJsonPath('message', 'Data not found.');

        $this->postJson('/api/districts/99999/restore')->assertNotFound();
    }

    public function test_restore_city_ditolak_409_jika_province_masih_terhapus(): void
    {
        $city = $this->buatCity();
        $city->delete();
        $city->province->delete();
        $this->loginSebagai('admin');

        $this->postJson("/api/cities/{$city->id}/restore")
            ->assertStatus(409)
            ->assertJsonPath('message', 'Province is deleted.');

        $this->assertSoftDeleted('cities', ['id' => $city->id]);
    }

    public function test_restore_district_ditolak_409_jika_city_masih_terhapus(): void
    {
        $district = $this->buatDistrict();
        $district->delete();
        $district->city->delete();
        $this->loginSebagai('admin');

        $this->postJson("/api/districts/{$district->id}/restore")
            ->assertStatus(409)
            ->assertJsonPath('message', 'City is deleted.');

        $this->assertSoftDeleted('districts', ['id' => $district->id]);
    }
}