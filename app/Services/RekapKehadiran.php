<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class RekapKehadiran
{
    public function perBulan(int $nbm, int $tahun): array
    {
        $batas = config('absensi.batas_terlambat');
        $awal = "$tahun-01-01";
        $akhir = "$tahun-12-31";

        $baris = DB::select(<<<'SQL'
        SELECT MONTH(u.tanggal) AS bulan,
          SUM(u.izin = 1) AS izin,
          SUM(u.izin = 0 AND u.hadir = 1 AND u.jam_hadir <= ?) AS tepat_waktu,
          SUM(u.izin = 0 AND u.hadir = 1 AND u.jam_hadir > ?) AS terlambat,
          SUM(u.izin = 0 AND u.hadir = 1 AND u.jam_hadir IS NULL) AS tanpa_jam,
          TIME_FORMAT(SEC_TO_TIME(AVG(CASE WHEN u.izin = 0 THEN TIME_TO_SEC(u.jam_hadir) END)), '%H:%i') AS rata_datang,
          TIME_FORMAT(SEC_TO_TIME(AVG(CASE WHEN u.izin = 0 THEN TIME_TO_SEC(u.jam_pulang) END)), '%H:%i') AS rata_pulang
        FROM (
          SELECT tanggal, hadir, izin, jam_hadir, jam_pulang FROM kehadiran
           WHERE nbm = ? AND tanggal BETWEEN ? AND ?
          UNION ALL
          SELECT a.tanggal, a.hadir, a.izin, a.jam_hadir, a.jam_pulang FROM kehadiran_arsip a
           WHERE a.nbm = ? AND a.tanggal BETWEEN ? AND ?
             AND NOT EXISTS (SELECT 1 FROM kehadiran k WHERE k.nbm = a.nbm AND k.tanggal = a.tanggal)
        ) u
        GROUP BY MONTH(u.tanggal)
        SQL, [$batas, $batas, $nbm, $awal, $akhir, $nbm, $awal, $akhir]);

        $bulan = [];
        for ($b = 1; $b <= 12; $b++) {
            $bulan[$b] = ['bulan' => $b, 'tepat_waktu' => 0, 'terlambat' => 0, 'izin' => 0,
                          'rata_datang' => null, 'rata_pulang' => null];
        }
        $total = ['tepat_waktu' => 0, 'terlambat' => 0, 'izin' => 0];
        $tanpaJam = 0;

        foreach ($baris as $r) {
            $b = (int) $r->bulan;
            foreach (array_keys($total) as $k) {
                $bulan[$b][$k] = (int) $r->$k;
                $total[$k] += (int) $r->$k;
            }
            $bulan[$b]['rata_datang'] = $r->rata_datang;
            $bulan[$b]['rata_pulang'] = $r->rata_pulang;
            $tanpaJam += (int) $r->tanpa_jam;
        }

        return ['nbm' => $nbm, 'tahun' => $tahun, 'bulan' => array_values($bulan),
                'total' => $total, 'tanpa_jam' => $tanpaJam];
    }

    public function tahunTersedia(): array
    {
        return array_map(
            fn ($r) => (int) $r->tahun,
            DB::select('SELECT YEAR(tanggal) AS tahun FROM kehadiran UNION SELECT YEAR(tanggal) FROM kehadiran_arsip ORDER BY tahun DESC')
        );
    }
}