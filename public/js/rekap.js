(() => {
  const akar = document.getElementById('rekap');
  const guru = JSON.parse(document.getElementById('data-guru').textContent);
  const nama = document.getElementById('nama');
  const tahun = document.getElementById('tahun');
  const pesan = document.getElementById('pesan');
  const area = document.getElementById('area');
  const catatan = document.getElementById('catatan');
  const BULAN = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
  const BULAN_PENUH = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  const jam = (s) => (s ? s.replace(':', '.') + ' WIB' : null);
  let grafik = null;
  let permintaan = 0;

  function tampilkanPesan(teks) {
    pesan.textContent = teks;
    pesan.hidden = false;
    area.hidden = true;
    catatan.hidden = true;
  }

  function gambar(d) {
    document.getElementById('nama-guru').textContent = d.guru.nama;
    document.getElementById('info-guru').textContent = `${d.guru.jabatan}, tahun ${d.tahun}`;
    for (const k of Object.keys(d.total)) {
      document.getElementById('total-' + k).textContent = d.total[k];
    }
    catatan.hidden = d.tanpa_jam === 0;
    catatan.textContent = `${d.tanpa_jam} catatan hadir tanpa jam tidak dihitung.`;
    pesan.hidden = true;
    area.hidden = false;

    const seri = (label, kunci, warna, opsi = {}) => ({
      label, data: d.bulan.map((b) => b[kunci]),
      borderColor: warna, pointBackgroundColor: warna, backgroundColor: warna,
      borderWidth: 3, tension: 0.35, pointRadius: 3, pointHoverRadius: 6, ...opsi,
    });

    if (grafik) grafik.destroy();
    grafik = new Chart(document.getElementById('grafik'), {
      type: 'line',
      data: {
        labels: BULAN,
        datasets: [
          seri('Tepat waktu', 'tepat_waktu', '#424874', { fill: true, backgroundColor: 'rgba(166,177,225,.28)' }),
          seri('Terlambat', 'terlambat', '#C96F1D', { pointStyle: 'rectRot' }),
          seri('Izin', 'izin', '#7B88C9', { borderDash: [6, 4], pointStyle: 'triangle' }),
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 400 },
        interaction: { mode: 'index', intersect: false },
        scales: {
          x: { grid: { display: false } },
          y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#EEE9FB' } },
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#424874', padding: 12, boxPadding: 4,
            callbacks: {
              title: (i) => `${BULAN_PENUH[i[0].dataIndex]} ${d.tahun}`,
              afterBody: (i) => {
                const b = d.bulan[i[0].dataIndex];
                return b.rata_datang
                  ? `Rata-rata datang ${jam(b.rata_datang)}, pulang ${jam(b.rata_pulang) ?? '-'}`
                  : 'Belum ada data jam';
              },
            },
          },
        },
      },
    });
  }

  async function muatRekap() {
    if (!Object.hasOwn(guru, nama.value)) return; // nama belum cocok dengan daftar
    const nbm = guru[nama.value]; // NBM 0 sah: jangan dites dengan "if (nbm)"
    const id = ++permintaan;
    const url = akar.dataset.urlTemplate.replace('__NBM__', nbm) + '?tahun=' + tahun.value;
    try {
      const res = await fetch(url, { headers: { Accept: 'application/json' } });
      if (id !== permintaan) return; // sudah ada permintaan yang lebih baru
      if (res.status === 404) return tampilkanPesan('Nama ini tidak ditemukan di data sekolah.');
      if (res.status === 422) return tampilkanPesan('Tahun tidak valid.');
      if (!res.ok) throw new Error(res.status);
      gambar(await res.json());
    } catch {
      if (id === permintaan) tampilkanPesan('Data belum bisa dimuat. Periksa koneksi ke server, lalu coba lagi.');
    }
  }

  nama.addEventListener('input', muatRekap);
  tahun.addEventListener('change', muatRekap);
})();