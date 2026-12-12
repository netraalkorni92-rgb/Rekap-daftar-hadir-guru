<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Rekap Kehadiran Guru dan Karyawan</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap">
<style>
:root{--lavender:#F4EEFF;--mist:#DCD6F7;--periwinkle:#A6B1E1;--navy:#424874;--periwinkle-dark:#7B88C9;--amber:#C96F1D;--muted:#5E6594}
*{box-sizing:border-box}
body{margin:0;background:var(--lavender);color:var(--navy);font-family:"Plus Jakarta Sans",system-ui,"Segoe UI",sans-serif;line-height:1.5}
.app{display:grid;grid-template-columns:280px minmax(0,1fr);gap:24px;min-height:100vh;padding:16px}
.side{align-self:start;position:sticky;top:16px;background:var(--navy);color:var(--mist);border-radius:24px;padding:28px 22px}
.side h1{margin:0 0 2px;font-size:1.25rem;color:#fff}
.side p{margin:0 0 28px;font-size:.875rem}
.side label{display:block;margin-bottom:6px;font-size:.875rem;font-weight:600}
.side input,.side select{width:100%;margin-bottom:20px;padding:11px 12px;border:0;border-radius:10px;background:var(--lavender);color:var(--navy);font:inherit}
:focus-visible{outline:3px solid var(--periwinkle-dark);outline-offset:2px}
.side :focus-visible{outline-color:#fff}
main{padding:12px 8px}
main h2{margin:0;font-size:1.75rem;line-height:1.2}
.info{margin:4px 0 24px;color:var(--muted)}
.stat{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin:0 0 16px}
.kartu{background:#fff;border-radius:14px;padding:18px 20px}
.kartu dt{display:flex;align-items:center;gap:8px;font-size:.875rem;color:var(--muted)}
.kartu dd{margin:4px 0 0;font-size:2rem;font-weight:700}
.kartu small{font-size:.875rem;font-weight:400;color:var(--muted)}
.penanda{width:22px;border-top:3px solid}
.tepat{color:var(--navy)}.telat{color:var(--amber)}.izin{color:var(--periwinkle-dark);border-top-style:dashed}
.grafik{background:#fff;border-radius:20px;padding:20px}
.area{position:relative;height:340px}
.pesan{display:grid;place-items:center;height:340px;color:var(--muted);text-align:center}
.catatan{margin:12px 0 0;font-size:.875rem;color:var(--muted)}
@media(max-width:860px){.app{grid-template-columns:1fr}.side{position:static}.stat{grid-template-columns:1fr}}
</style>
</head>
<body>
<div class="app">
  <aside class="side">
    <h1>Rekap Kehadiran</h1>
    <p>Guru dan karyawan</p>
    <label for="nama">Nama</label>
    <input id="nama" list="daftar-guru" autocomplete="off" placeholder="Ketik atau pilih nama">
    <datalist id="daftar-guru">
      @foreach ($guru as $nama => $nbm)
        <option value="{{ $nama }}">
      @endforeach
    </datalist>
    <label for="tahun">Tahun</label>
    <select id="tahun">
      @foreach ($tahun as $t)
        <option value="{{ $t }}"{!! $t == $sekarang ? ' selected' : '' !!}>{{ $t }}</option>
      @endforeach
    </select>
  </aside>

  <main id="rekap" data-url-template="/api/rekap/__NBM__">
    <h2 id="nama-guru">Grafik kehadiran</h2>
    <p class="info" id="info-guru">Belum ada nama dipilih.</p>

    <dl class="stat">
      <div class="kartu"><dt><span class="penanda tepat"></span>Tepat waktu</dt><dd><span id="total-tepat_waktu">–</span> <small>hari</small></dd></div>
      <div class="kartu"><dt><span class="penanda telat"></span>Terlambat</dt><dd><span id="total-terlambat">–</span> <small>hari</small></dd></div>
      <div class="kartu"><dt><span class="penanda izin"></span>Izin</dt><dd><span id="total-izin">–</span> <small>hari</small></dd></div>
    </dl>

    <section class="grafik">
      <div id="pesan" class="pesan">Pilih nama guru atau karyawan untuk melihat grafik.</div>
      <div id="area" class="area" hidden><canvas id="grafik" role="img" aria-label="Grafik kehadiran per bulan"></canvas></div>
      <p id="catatan" class="catatan" hidden></p>
    </section>
  </main>
</div>

<script type="application/json" id="data-guru">@json($guru)</script>
<script src="/vendor/chart.umd.js"></script>
<script src="/js/rekap.js"></script>
</body>
</html>