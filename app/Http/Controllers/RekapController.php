<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GuruKaryawan;
use App\Services\RekapKehadiran;

class RekapController extends Controller
{
     public function index(RekapKehadiran $rekap)
    {
        $sekarang = now(config('app.timezone'))->year;
        $tahun = collect($rekap->tahunTersedia())->push($sekarang)->unique()->sortDesc()->values();
        $guru = GuruKaryawan::orderBy('Nama')->pluck('NBM', 'Nama');

        return view('rekap', compact('guru', 'tahun', 'sekarang'));
    }

    public function data(Request $request, int $nbm, RekapKehadiran $rekap)
    {
        $guru = GuruKaryawan::findOrFail($nbm);
        $v = $request->validate(['tahun' => 'sometimes|integer|between:2000,2100']);
        $tahun = (int) ($v['tahun'] ?? now(config('app.timezone'))->year);

        return response()->json(
            ['guru' => ['nbm' => (int) $guru->NBM, 'nama' => $guru->Nama, 'jabatan' => $guru->Jabatan]]
            + $rekap->perBulan($nbm, $tahun)
        );
    }
}
