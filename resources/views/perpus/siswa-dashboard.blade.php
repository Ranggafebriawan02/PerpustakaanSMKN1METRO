<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Portal Siswa - Perpustakaan SMKN 1 Metro</title>
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>
  <!-- JsBarcode -->
  <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

  <script>
    tailwind.config = { theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] } } } }
  </script>
  <style>
    html { font-size: 106.25%; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }
    @keyframes rise { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
    section:not(.hidden) { animation: rise .35s ease-out both; }
  </style>
</head>
<body class="text-slate-700 bg-slate-50 min-h-screen flex flex-col">

  <!-- Top Navbar Khusus Siswa -->
  <header class="h-16 bg-white/85 backdrop-blur border-b border-slate-200/70 px-4 md:px-8 flex items-center justify-between sticky top-0 z-30">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-2xl bg-emerald-600 text-white flex items-center justify-center font-black shadow-lg shadow-emerald-600/25">
        <i data-lucide="book-open" class="w-5 h-5"></i>
      </div>
      <div>
        <h1 class="font-extrabold text-sm text-slate-900 leading-tight">PERPUSTAKAAN SMKN 1 METRO</h1>
        <p class="text-[11px] text-emerald-600 font-extrabold tracking-wider uppercase">Portal Siswa / Pemustaka</p>
      </div>
    </div>

    <!-- Right Profile & Quick Actions -->
    <div class="flex items-center gap-3 sm:gap-4">
      <!-- Tombol Pinjam Cepat Jam Pelajaran -->
      <a href="{{ route('pinjam.cepat') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-lg shadow-emerald-600/20 flex items-center gap-1.5 transition">
        <i data-lucide="book-open-check" class="w-4 h-4"></i>
        <span class="hidden sm:inline">Pinjam Jam Pelajaran</span>
        <span class="sm:hidden">Pinjam</span>
      </a>

      <!-- User Info & Logout -->
      <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
        <img src="{{ session('user_avatar', 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100') }}" class="w-9 h-9 rounded-full object-cover ring-2 ring-emerald-500/30 shadow-sm" alt="Avatar">
        <div class="text-left text-xs leading-tight hidden sm:block">
          <p class="font-bold text-slate-800">{{ session('user_name', 'Siswa SMKN 1 Metro') }}</p>
          <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.2 rounded-full border border-emerald-200 uppercase">Siswa Aktif</span>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="ml-1">
          @csrf
          <button type="submit" title="Keluar / Logout" class="p-2 text-rose-500 hover:bg-rose-50 rounded-xl transition">
            <i data-lucide="log-out" class="w-4 h-4"></i>
          </button>
        </form>
      </div>
    </div>
  </header>

  <!-- Flash Message -->
  @if(session('success'))
  <div class="max-w-6xl mx-auto w-full p-4 pb-0">
    <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold rounded-2xl flex items-center gap-2 shadow-sm">
      <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600 flex-shrink-0"></i>
      <span>{{ session('success') }}</span>
    </div>
  </div>
  @endif

  <!-- Main Content Container -->
  <main class="flex-1 max-w-6xl w-full mx-auto p-4 md:p-6 space-y-6">

    <!-- Hero Card Sambutan & Kartu Anggota Digital Siswa -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      
      <!-- Greeting & Profil Singkat Siswa -->
      <div class="lg:col-span-2 bg-gradient-to-br from-emerald-700 via-emerald-800 to-teal-950 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-emerald-900/15 relative overflow-hidden flex flex-col justify-between">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-amber-300/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-16 -top-16 w-56 h-56 bg-emerald-400/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="space-y-3 relative z-10">
          <span class="px-3 py-1 bg-amber-400 text-emerald-950 rounded-full text-xs font-black uppercase tracking-wider shadow">
            Selamat Datang di Perpustakaan
          </span>
          <h2 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight">
            Halo, {{ session('user_name', $siswa->nama_lengkap ?? 'Siswa') }}! 👋
          </h2>
          <p class="text-xs text-emerald-100 max-w-lg leading-relaxed">
            Gunakan portal ini untuk mencari buku pelajaran/novel, mengecek lokasi rak, serta memantau buku yang sedang kamu pinjam.
          </p>
        </div>

        <div class="grid grid-cols-3 gap-3 pt-6 border-t border-white/20 mt-6 relative z-10 text-xs">
          <div class="bg-white/10 p-3 rounded-2xl backdrop-blur-sm">
            <span class="text-[11px] text-emerald-200 block font-medium">Kelas / Jurusan</span>
            <strong class="font-extrabold text-sm text-white">{{ $siswa->kelas_jabatan ?? session('user_kelas', 'X AKL 1') }}</strong>
          </div>
          <div class="bg-white/10 p-3 rounded-2xl backdrop-blur-sm">
            <span class="text-[11px] text-emerald-200 block font-medium">NISN / Identitas</span>
            <strong class="font-extrabold text-sm text-amber-300 font-mono">{{ $siswa->nis_nip ?? session('user_nis', '-') }}</strong>
          </div>
          <div class="bg-white/10 p-3 rounded-2xl backdrop-blur-sm">
            <span class="text-[11px] text-emerald-200 block font-medium">Buku Dipinjam</span>
            <strong class="font-extrabold text-sm text-emerald-300">{{ $riwayatPinjam->where('status', 'dipinjam')->count() }} Buku</strong>
          </div>
        </div>
      </div>

      <!-- Kartu Barcode Siswa Digital Resmi -->
      <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-md flex flex-col items-center justify-between space-y-4">
        <div class="w-full flex items-center justify-between border-b border-slate-100 pb-3">
          <div class="flex items-center gap-2">
            <i data-lucide="id-card" class="w-4 h-4 text-emerald-600"></i>
            <span class="font-extrabold text-xs text-slate-800">Kartu Anggota Digital</span>
          </div>
          <span class="text-[11px] font-black text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">AKTIF</span>
        </div>

        <!-- Render Barcode -->
        <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-2xl w-full flex flex-col items-center justify-center">
          <svg id="siswa-barcode-canvas" class="max-w-full h-14"></svg>
          <span class="text-xs font-mono font-bold text-slate-800 tracking-wider mt-1">{{ $siswa->nis_nip ?? session('user_nis', '2201012345') }}</span>
        </div>

        <p class="text-[11px] text-slate-400 text-center leading-tight">
          Tunjukkan barcode ini kepada petugas perpustakaan saat meminjam buku di meja sirkulasi.
        </p>
      </div>

    </div>

    <!-- Tabs Navigasi Kebutuhan Siswa -->
    <div class="flex items-center gap-2 border-b border-slate-200 pb-2">
      <button onclick="switchSiswaTab('katalog')" id="tab-btn-katalog" class="px-4 py-2 rounded-xl text-sm font-bold transition flex items-center gap-2 bg-emerald-600 text-white shadow-lg shadow-emerald-600/20">
        <i data-lucide="book" class="w-4 h-4"></i>
        <span>Koleksi Buku & Rak</span>
      </button>
      <button onclick="switchSiswaTab('pinjaman')" id="tab-btn-pinjaman" class="px-4 py-2 rounded-xl text-sm font-bold transition flex items-center gap-2 text-slate-600 hover:text-emerald-700 hover:bg-white">
        <i data-lucide="clock" class="w-4 h-4"></i>
        <span>Buku yang Sedang Dipinjam</span>
        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[11px] flex items-center justify-center">
          {{ $riwayatPinjam->where('status', 'dipinjam')->count() }}
        </span>
      </button>
    </div>

    <!-- TAB 1: PENCARIAN BUKU & LOKASI RAK -->
    <section id="siswa-tab-katalog" class="space-y-4">
      <div class="bg-white p-4 rounded-2xl border border-slate-200/70 shadow-sm flex flex-col sm:flex-row gap-3 items-center justify-between">
        <div class="relative w-full sm:w-96">
          <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-3 text-slate-400"></i>
          <input type="text" id="siswa-search-buku" oninput="filterKatalogSiswa()" placeholder="Cari judul buku, penulis, jurusan..." class="w-full pl-10 pr-4 py-2.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 font-medium" />
        </div>
        <div class="flex items-center gap-2 w-full sm:w-auto">
          <select id="siswa-filter-kategori" onchange="filterKatalogSiswa()" class="text-xs border border-slate-200 rounded-xl px-3 py-2.5 bg-white font-medium focus:outline-none">
            <option value="">Semua Jurusan & Kategori</option>
            <option value="Akuntansi & Keuangan (AKL)">Akuntansi (AKL)</option>
            <option value="Bisnis Daring & Pemasaran (BDP)">Pemasaran (BDP)</option>
            <option value="Tata Kelola Perkantoran (OTKP)">Perkantoran (OTKP)</option>
            <option value="Perhotelan">Perhotelan (HTL)</option>
            <option value="Tata Boga">Tata Boga (TBG)</option>
            <option value="Usaha Perjalanan Wisata (UPW)">Pariwisata (UPW)</option>
            <option value="Novel & Sastra">Novel & Sastra</option>
            <option value="Umum & Self Improvement">Pengembangan Diri</option>
          </select>
        </div>
      </div>

      <!-- Grid Kartu Buku untuk Siswa -->
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 sm:gap-5" id="siswa-buku-grid">
        @foreach($bukuList as $b)
        <div class="siswa-buku-card group bg-white rounded-2xl border border-slate-200/70 overflow-hidden hover:shadow-xl hover:shadow-emerald-900/10 hover:-translate-y-1 transition duration-300 flex flex-col" data-judul="{{ strtolower($b->judul_buku) }}" data-penulis="{{ strtolower($b->penulis) }}" data-kategori="{{ $b->kategori }}">
          <div class="relative aspect-[3/4] bg-slate-100 overflow-hidden">
            <img src="{{ $b->cover_img ?? 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400' }}" alt="{{ $b->judul_buku }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
            <div class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-black/45 to-transparent"></div>
            <span class="absolute top-2.5 left-2.5 max-w-[80%] truncate px-2 py-0.5 rounded-full text-[11px] font-bold bg-white/90 text-emerald-800 backdrop-blur">{{ $b->kategori }}</span>
            @if($b->stok_tersedia > 0)
              <span class="absolute bottom-2.5 right-2.5 px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500 text-white">Stok {{ $b->stok_tersedia }}</span>
            @else
              <span class="absolute bottom-2.5 right-2.5 px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-500 text-white">Habis</span>
            @endif
          </div>
          <div class="p-3.5 flex-1 flex flex-col justify-between gap-2">
            <div>
              <h4 class="font-bold text-sm text-slate-900 line-clamp-2 leading-snug">{{ $b->judul_buku }}</h4>
              <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $b->penulis }}</p>
            </div>
            <span class="inline-flex items-center gap-1 w-fit font-bold text-amber-800 bg-amber-50 px-2 py-0.5 rounded-lg border border-amber-200 text-[11px]">
              <i data-lucide="map-pin" class="w-3 h-3"></i> Rak {{ $b->lokasi_rak }}
            </span>
          </div>
        </div>
        @endforeach
      </div>
    </section>

    <!-- TAB 2: RIWAYAT PEMINJAMAN SISWA INI -->
    <section id="siswa-tab-pinjaman" class="hidden space-y-4">
      <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
        <div class="p-4 bg-slate-50 border-b border-slate-100">
          <h3 class="font-extrabold text-xs text-slate-800 flex items-center gap-2">
            <i data-lucide="book-marked" class="w-4 h-4 text-emerald-600"></i>
            <span>Daftar Buku Pinjaman Saya</span>
          </h3>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs">
            <thead>
              <tr class="bg-slate-50 text-slate-500 font-semibold uppercase text-[11px] tracking-wider border-b border-slate-200">
                <th class="py-3 px-4">Kode Pinjam</th>
                <th class="py-3 px-4">Buku yang Dipinjam</th>
                <th class="py-3 px-3">Tanggal Pinjam</th>
                <th class="py-3 px-3">Batas Jatuh Tempo</th>
                <th class="py-3 px-3 text-center">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
              @forelse($riwayatPinjam as $trx)
              @php
                $detail = $trx->detailTransaksi->first();
                $buku = $detail->buku ?? null;
              @endphp
              <tr class="hover:bg-slate-50">
                <td class="py-3 px-4 font-mono font-bold text-emerald-700">{{ $trx->kode_transaksi }}</td>
                <td class="py-3 px-4">
                  @if($buku)
                    <strong class="font-bold text-slate-900 block">{{ $buku->judul_buku }}</strong>
                    <span class="text-[11px] text-slate-400">Rak: {{ $buku->lokasi_rak }} • {{ $buku->kategori }}</span>
                  @else
                    <span class="italic text-slate-400">Buku dipinjam</span>
                  @endif
                </td>
                <td class="py-3 px-3 font-medium">{{ date('d/m/Y', strtotime($trx->tanggal_pinjam)) }}</td>
                <td class="py-3 px-3 font-bold {{ $trx->status === 'terlambat' ? 'text-rose-600' : 'text-slate-800' }}">
                  {{ date('d/m/Y', strtotime($trx->tanggal_jatuh_tempo)) }}
                </td>
                <td class="py-3 px-3 text-center">
                  @if($trx->status === 'dipinjam')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 ring-1 ring-amber-200"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Sedang Dipinjam</span>
                  @elseif($trx->status === 'dikembalikan')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Sudah Kembali</span>
                  @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 ring-1 ring-rose-200"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Terlambat</span>
                  @endif
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="py-8 text-center text-slate-400 italic">
                  Kamu belum meminjam buku apapun saat ini.
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </section>

  </main>

  <footer class="py-4 text-center text-xs text-slate-400 border-t border-slate-200 mt-8">
    © {{ date('Y') }} Sistem Perpustakaan Digital SMKN 1 Metro.
  </footer>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      lucide.createIcons();
      // Generate barcode siswa
      const nis = "{{ $siswa->nis_nip ?? session('user_nis', '2201012345') }}";
      try {
        JsBarcode("#siswa-barcode-canvas", nis, {
          format: "CODE128",
          width: 2,
          height: 40,
          displayValue: false
        });
      } catch (e) {}
    });

    function switchSiswaTab(tab) {
      const tabKatalog = document.getElementById('siswa-tab-katalog');
      const tabPinjaman = document.getElementById('siswa-tab-pinjaman');
      const btnKatalog = document.getElementById('tab-btn-katalog');
      const btnPinjaman = document.getElementById('tab-btn-pinjaman');

      if (tab === 'katalog') {
        tabKatalog.classList.remove('hidden');
        tabPinjaman.classList.add('hidden');
        btnKatalog.className = 'px-4 py-2 rounded-xl text-sm font-bold transition flex items-center gap-2 bg-emerald-600 text-white shadow-lg shadow-emerald-600/20';
        btnPinjaman.className = 'px-4 py-2 rounded-xl text-sm font-bold transition flex items-center gap-2 text-slate-600 hover:text-emerald-700 hover:bg-white';
      } else {
        tabPinjaman.classList.remove('hidden');
        tabKatalog.classList.add('hidden');
        btnPinjaman.className = 'px-4 py-2 rounded-xl text-sm font-bold transition flex items-center gap-2 bg-emerald-600 text-white shadow-lg shadow-emerald-600/20';
        btnKatalog.className = 'px-4 py-2 rounded-xl text-sm font-bold transition flex items-center gap-2 text-slate-600 hover:text-emerald-700 hover:bg-white';
      }
      lucide.createIcons();
    }

    function filterKatalogSiswa() {
      const q = (document.getElementById('siswa-search-buku').value || '').toLowerCase();
      const kat = document.getElementById('siswa-filter-kategori').value;
      const cards = document.querySelectorAll('.siswa-buku-card');

      cards.forEach(card => {
        const judul = card.getAttribute('data-judul');
        const penulis = card.getAttribute('data-penulis');
        const kategori = card.getAttribute('data-kategori');

        const matchQ = judul.includes(q) || penulis.includes(q);
        const matchKat = !kat || kategori === kat;

        if (matchQ && matchKat) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    }
  </script>
</body>
</html>
