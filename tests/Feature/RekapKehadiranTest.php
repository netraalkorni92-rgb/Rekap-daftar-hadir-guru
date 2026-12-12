<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Services\RekapKehadiran;
use Tests\Concerns\MemakaiSkemaSekolah;

class RekapKehadiranTest extends TestCase
{
    use MemakaiSkemaSekolah;

    private function rekap(int $nbm = 100, int $tahun = 2026): array
    {
        return app(RekapKehadiran::class)->perBulan($nbm, $tahun);
    }

    public function test_batas_0645_inklusif_dan_baris_izin_dihitung_izin_saja(): void
    {
        $this->catat('kehadiran', 100, '2026-03-02', ['hadir' => 1, 'jam_hadir' => '06:45:00']);
        $this->catat('kehadiran', 100, '2026-03-03', ['hadir' => 1, 'jam_hadir' => '06:45:01']);
        $this->catat('kehadiran', 100, '2026-03-04', ['izin' => 1]);
        $this->catat('kehadiran', 100, '2026-03-05', ['hadir' => 1, 'izin' => 1, 'jam_hadir' => '06:00:00']);
        $r = $this->rekap();
        $this->assertCount(12, $r['bulan']);
        $this->assertSame(3, $r['bulan'][2]['bulan']);
        $this->assertSame(['tepat_waktu' => 1, 'terlambat' => 1, 'izin' => 2], $r['total']);
    }

    public function test_arsip_digabung_dan_kehadiran_menang_bila_tanggal_sama(): void
    {
        $this->catat('kehadiran_arsip', 100, '2026-01-05', ['hadir' => 1, 'jam_hadir' => '06:30:00']);
        $this->catat('kehadiran_arsip', 100, '2026-01-06', ['hadir' => 1, 'jam_hadir' => '06:30:00']);
        $this->catat('kehadiran', 100, '2026-01-06', ['hadir' => 1, 'jam_hadir' => '07:10:00']);
        $jan = $this->rekap()['bulan'][0];
        $this->assertSame([1, 1], [$jan['tepat_waktu'], $jan['terlambat']]);
    }

    public function test_hadir_tanpa_jam_dan_rata_rata_jam_tanpa_baris_izin(): void
    {
        $this->catat('kehadiran', 100, '2026-05-04', ['hadir' => 1, 'jam_hadir' => '06:40:00', 'jam_pulang' => '14:00:00']);
        $this->catat('kehadiran', 100, '2026-05-05', ['hadir' => 1, 'jam_hadir' => '06:50:00', 'jam_pulang' => '14:10:00']);
        $this->catat('kehadiran', 100, '2026-05-06', ['izin' => 1, 'jam_hadir' => '10:00:00']);
        $this->catat('kehadiran', 100, '2026-05-07', ['hadir' => 1]);
        $r = $this->rekap();
        $mei = $r['bulan'][4];
        $this->assertSame(['06:45', '14:05'], [$mei['rata_datang'], $mei['rata_pulang']]);
        $this->assertSame(2, $mei['tepat_waktu'] + $mei['terlambat']);
        $this->assertSame(1, $r['tanpa_jam']);
    }

    public function test_nbm_nol_tahun_kosong_dan_hanya_guru_serta_tahun_diminta(): void
    {
        $this->catat('kehadiran', 0, '2026-03-02', ['hadir' => 1, 'jam_hadir' => '06:30:00']);
        $this->catat('kehadiran', 100, '2026-03-02', ['hadir' => 1, 'jam_hadir' => '06:30:00']);
        $this->catat('kehadiran', 0, '2025-03-02', ['hadir' => 1, 'jam_hadir' => '06:30:00']);
        $this->assertSame(1, $this->rekap(0)['total']['tepat_waktu']);
        $kosong = $this->rekap(0, 2030);
        $this->assertCount(12, $kosong['bulan']);
        $this->assertSame(['tepat_waktu' => 0, 'terlambat' => 0, 'izin' => 0], $kosong['total']);
    }

    public function test_tahun_tersedia_dari_kedua_tabel_terbesar_dulu(): void
    {
        $this->catat('kehadiran', 100, '2026-01-05');
        $this->catat('kehadiran_arsip', 100, '2024-01-05');
        $this->assertSame([2026, 2024], app(RekapKehadiran::class)->tahunTersedia());
    }
}
