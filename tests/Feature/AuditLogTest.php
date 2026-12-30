<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\WilayahHelpers;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase, WilayahHelpers;

    public function test_perubahan_city_tercatat_di_audit_log(): void
    {
        $city = $this->buatCity();
        $namaLama = $city->name;
        $operator = $this->loginSebagai('operator');
        $log = $this->captureLog('audit');

        $this->patchJson("/api/cities/{$city->id}", ['name' => 'Kota Mataram'])->assertOk();

        $lines = $this->logLines($log);
        $this->assertCount(1, $lines);
        $this->assertSame('city.updated', $lines[0]['message']);
        $this->assertSame($operator->id, $lines[0]['context']['user_id']);
        $this->assertSame($city->id, $lines[0]['context']['id']);
        $this->assertEquals(
            ['name' => ['old' => $namaLama, 'new' => 'Kota Mataram']],
            $lines[0]['context']['changes']
        );
    }

    public function test_district_baru_tercatat_dengan_semua_kolom(): void
    {
        $city = $this->buatCity();
        $this->loginSebagai('operator');
        $log = $this->captureLog('audit');

        $this->postJson('/api/districts', [
            'city_id' => $city->id, 'code' => 'XX.01.05', 'name' => 'Selaparang',
        ])->assertCreated();

        $lines = $this->logLines($log);
        $this->assertCount(1, $lines);
        $this->assertSame('district.created', $lines[0]['message']);
        $this->assertEquals([
            'city_id' => ['old' => null, 'new' => $city->id],
            'code' => ['old' => null, 'new' => 'XX.01.05'],
            'name' => ['old' => null, 'new' => 'Selaparang'],
        ], $lines[0]['context']['changes']);
    }

    public function test_hapus_lalu_pulihkan_city_menulis_tepat_dua_baris(): void
    {
        $city = $this->buatCity();
        $this->loginSebagai('admin');
        $log = $this->captureLog('audit');

        $this->deleteJson("/api/cities/{$city->id}")->assertNoContent();
        $this->postJson("/api/cities/{$city->id}/restore")->assertOk();

        $lines = $this->logLines($log);
        $this->assertCount(2, $lines);
        $this->assertSame(['city.deleted', 'city.restored'], array_column($lines, 'message'));
    }

    public function test_request_yang_ditolak_tidak_menulis_audit_log(): void
    {
        $city = $this->buatCity();
        $this->buatDistrict($city);
        $log = $this->captureLog('audit');

        $this->loginSebagai('user');
        $this->postJson('/api/cities', [
            'province_id' => $city->province_id, 'code' => 'XX.77', 'name' => 'Ditolak',
        ])->assertForbidden();

        $this->loginSebagai('admin');
        $this->deleteJson("/api/cities/{$city->id}")->assertStatus(409);
        $this->postJson('/api/cities', [])->assertUnprocessable();

        $this->assertSame([], $this->logLines($log));
    }

    public function test_seeder_tidak_menulis_audit_log(): void
    {
        $log = $this->captureLog('audit');

        $this->seed();

        $this->assertSame([], $this->logLines($log));
    }
}