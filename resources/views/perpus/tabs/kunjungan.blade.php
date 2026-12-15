<!-- ======================================================== -->
<!-- TAB: DATA KUNJUNGAN (ABSENSI PENGUNJUNG)               -->
<!-- ======================================================== -->
<section id="tab-kunjungan" class="tab-page space-y-4 sm:space-y-5">

  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
      <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Data Kunjungan Perpustakaan</h2>
      <p class="text-xs sm:text-sm text-slate-500 mt-1">Lihat riwayat kunjungan lengkap dengan filter per hari, minggu, atau bulan.</p>
    </div>
    <div class="no-print flex flex-wrap items-center gap-2">
      <a href="#" onclick="cetakLaporan()" class="min-h-[44px] px-3.5 bg-white border border-slate-300 text-slate-800 hover:bg-slate-50 rounded-xl text-xs sm:text-sm font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
        <i data-lucide="printer" class="w-4 h-4" aria-hidden="true"></i>
        <span>Cetak Laporan</span>
      </a>
      <a href="{{ route('pengunjung.index') }}" class="min-h-[44px] px-3.5 bg-sky-700 hover:bg-sky-800 text-white rounded-xl text-xs sm:text-sm font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
        <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
        <span>Catat Kunjungan Baru</span>
      </a>
    </div>
  </div>

  <!-- Filter Controls -->
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3 mb-4">
    <div class="rounded-xl border border-slate-200 p-3 bg-white">
      <label class="text-[11px] font-bold text-slate-600 mb-1.5 block">Filter Periode</label>
      <select id="filter-periode-kunjungan" onchange="muatDataKunjungan()"
        class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-sky-500/30">
        <option value="hari">Hari Ini</option>
        <option value="minggu">Minggu Ini</option>
        <option value="bulan">Bulan Ini</option>
        <option value="3bulan">3 Bulan Terakhir</option>
        <option value="semua">Semua Waktu</option>
      </select>
    </div>

    <div class="rounded-xl border border-slate-200 p-3 bg-white">
      <label class="text-[11px] font-bold text-slate-600 mb-1.5 block">Tampilkan</label>
      <select id="filter-tampil-kunjungan" onchange="muatDataKunjungan()"
        class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-sky-500/30">
        <option value="50">50 terbaru</option>
        <option value="100">100 terbaru</option>
        <option value="all">Semua</option>
      </select>
    </div>

    <div class="rounded-xl border border-slate-200 p-3 bg-white hidden sm:block">
      <label class="text-[11px] font-bold text-slate-600 mb-1.5 block">Urutan</label>
      <select id="filter-urutan-kunjungan" onchange="muatDataKunjungan()"
        class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-sky-500/30">
        <option value="baru_ke_lama">Baru ke Lama</option>
        <option value="lama_ke_baru">Lama ke Baru</option>
      </select>
    </div>
  </div>

  <!-- Statistik Kartu -->
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3">
    @php
      $totalKunjungan = \App\Models\Kunjungan::count();
      $kunjunganHariIni = \App\Models\Kunjungan::whereDate('created_at', today())->count();
    @endphp
    <div class="bg-white rounded-xl border border-sky-200 p-3.5 sm:p-5 text-center">
      <div class="text-3xl sm:text-4xl font-extrabold text-sky-700 tabular-nums">{{ $totalKunjungan }}</div>
      <div class="text-xs sm:text-sm font-bold text-slate-600 mt-1">Total Kunjungan</div>
    </div>
    <div class="bg-white rounded-xl border border-sky-200 p-3.5 sm:p-5 text-center">
      <div class="text-3xl sm:text-4xl font-extrabold text-sky-700 tabular-nums">{{ $kunjunganHariIni }}</div>
      <div class="text-xs sm:text-sm font-bold text-slate-600 mt-1">Hari Ini</div>
    </div>
    <div class="bg-white rounded-xl border border-sky-200 p-3.5 sm:p-5 text-center">
      <div class="text-3xl sm:text-4xl font-extrabold text-sky-700 tabular-nums">0</div>
      <div class="text-xs sm:text-sm font-bold text-slate-600 mt-1">Minggu Ini</div>
    </div>
    <div class="bg-white rounded-xl border border-sky-200 p-3.5 sm:p-5 text-center">
      <div class="text-3xl sm:text-4xl font-extrabold text-sky-700 tabular-nums">0</div>
      <div class="text-xs sm:text-sm font-bold text-slate-600 mt-1">Bulan Ini</div>
    </div>
  </div>

  <!-- Tabel Data Kunjungan -->
  <div class="overflow-x-auto">
    <table class="w-full text-sm rounded-xl border border-slate-200">
      <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[11px]">
        <tr>
          <th class="py-3 pl-4 no-print">No</th>
          <th class="py-3 pl-4 no-print">Nama Pengunjung</th>
          <th class="py-3 pl-4 no-print">Kelas / Jabatan</th>
          <th class="py-3 pl-4 no-print">Keperluan</th>
          <th class="py-3 pl-4 no-print text-center">Tanggal</th>
          <th class="py-3 pl-4 no-print text-center">Waktu</th>
          <th class="py-3 pl-4 no-print text-center">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 text-slate-700" id="tbody-kunjungan-data">
        <!-- Data akan dimuat oleh JavaScript -->
      </tbody>
    </table>
  </div>

  <script>
    // Load kunjungan data based on filter
    function muatDataKunjungan() {
      const periode = document.getElementById('filter-periode-kunjungan').value;
      const tampil = document.getElementById('filter-tampil-kunjungan').value;
      const urutan = document.getElementById('filter-urutan-kunjungan').value;
      const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

      // Show loading state
      document.getElementById('tbody-kunjungan-data').innerHTML = '<tr class="h-64 flex items-center justify-center text-slate-400"><span class="w-full">Memuat data...</span></tr>';

      fetch(`/perpus/data-kunjungan?periode=${periode}&tampil=${tampil}&urutan=${urutan}`, {
        method: 'GET',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': csrfToken
        }
      })
      .then(response => response.json())
      .then(data => {
        let html = '';
        data.kunjungan.forEach((k, index) => {
          const createdAt = k.created_at ? k.created_at : 'N/A';

          html += `
            <tr class="border-b border-slate-100 hover:bg-slate-50">
              <td class="py-3 pl-4 font-medium text-sm tabular-nums">${index + 1}</td>
              <td class="py-3 pl-4 font-medium text-sm">
                <div class="truncate text-sm font-bold text-slate-800">${k.nama_pengunjung || '-'}</div>
                <div class="text-xs text-slate-500">${k.kelas_jabatan || '-'}</div>
              </td>
              <td class="py-3 pl-4 text-sm text-slate-500">${k.keperluan || '-'}</td>
              <td class="py-3 pl-4 text-center text-sm text-slate-500">${k.created_at ? k.created_at.substring(0, 10) : '-'}</td>
              <td class="py-3 pl-4 text-center text-sm text-slate-500">${k.created_at ? k.created_at.substring(11, 16) : '-'}</td>
              <td class="py-3 pl-4 text-center">
                <button class="text-xs font-medium text-sky-600 hover:text-sky-800" onclick="detailKunjungan(${k.id_kunjungan})">Lihat</button>
              </td>
            </tr>
          `;
        });
        if (data.kunjungan.length === 0) {
          html = '<tr class="h-64 flex items-center justify-center text-slate-400"><span class="w-full">Data tidak ditemukan dengan filter yang dipilih.</span></tr>';
        }
        document.getElementById('tbody-kunjungan-data').innerHTML = html;
      })
      .catch(error => {
        console.error('Error loading kunjungan data:', error);
        document.getElementById('tbody-kunjungan-data').innerHTML = '<tr class="h-64 flex items-center justify-center text-rose-600"><span class="w-fixed">Gagal memuat data. Coba lagi nanti.</span></tr>';
      });
    }

    // Buka detail kunjungan di modal
    function detailKunjungan(idKunjungan) {
      alert('Detail kunjungan ID: ' + idKunjungan);
      // Bisa di-expand later untuk menampilkan detail lengkap
    }

    // Cetak Laporan
    function cetakLaporan() {
      const periode = document.getElementById('filter-periode-kunjungan').value;
      window.open(`/perpus/laporan-kunjungan?periode=${periode}`, '_blank');
    }

    // Muat data awal
    muatDataKunjungan();
  </script>
</section>