<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use Tests\Concerns\MemakaiSkemaSekolah;
use Tests\TestCase;

class RekapApiTest extends TestCase
{
      use MemakaiSkemaSekolah;

    public function test_rekap_json_termasuk_nbm_nol(): void
    {
        $this->buatGuru(0, 'Ashya Lintang Amartya', 'Karyawan');
        $this->catat('kehadiran', 0, '2026-03-02', ['hadir' => 1, 'jam_hadir' => '06:30:00']);
        $this->getJson('/api/rekap/0?tahun=2026')->assertOk()
            ->assertJsonPath('guru.nama', 'Ashya Lintang Amartya')
            ->assertJsonCount(12, 'bulan')
            ->assertJsonPath('bulan.2.tepat_waktu', 1);
    }

    public function test_nbm_salah_404_dan_tahun_salah_422(): void
    {
        $this->buatGuru(100);
        $this->getJson('/api/rekap/999999')->assertNotFound();
        $this->getJson('/api/rekap/abc')->assertNotFound();
        $this->getJson('/api/rekap/100?tahun=abc')->assertStatus(422);
        $this->getJson('/api/rekap/100?tahun=2101')->assertStatus(422);
    }

    public function test_tahun_bawaan_menurut_wib(): void
    {
        $this->buatGuru(100);
        Carbon::setTestNow(Carbon::parse('2026-12-31 18:00:00', 'UTC')); // sudah 1 Jan 2027 di WIB
        $this->getJson('/api/rekap/100')->assertOk()->assertJsonPath('tahun', 2027);
    }
}
