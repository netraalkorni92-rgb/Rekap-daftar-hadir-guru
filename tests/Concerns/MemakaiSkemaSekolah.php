<?php

namespace Tests\Concerns;

use Illuminate\Support\Facades\DB;

trait MemakaiSkemaSekolah
{
    protected function setUpMemakaiSkemaSekolah(): void
    {
        // Pengaman: tes menghapus tabel, jangan sampai mengenai db_sekolah asli.
        if (! str_ends_with(DB::getDatabaseName(), '_test')) {
            throw new \RuntimeException('Tes hanya boleh jalan di database berakhiran _test.');
        }
        DB::unprepared(file_get_contents(base_path('tests/Fixtures/schema.sql')));
    }

    protected function buatGuru(int $nbm, string $nama = 'Guru Uji', string $jabatan = 'Guru'): void
    {
        DB::table('guru_karyawan')->insertOrIgnore(['No' => $nbm, 'NBM' => $nbm, 'Nama' => $nama, 'Jabatan' => $jabatan]);
    }

    protected function catat(string $tabel, int $nbm, string $tanggal, array $kolom = []): void
    {
        $this->buatGuru($nbm);
        DB::table($tabel)->insert(['nbm' => $nbm, 'tanggal' => $tanggal] + $kolom);
    }
}