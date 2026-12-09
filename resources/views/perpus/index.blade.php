<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sistem Informasi Manajemen Perpustakaan - SMKN 1 Metro</title>
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>
  <!-- JsBarcode -->
  <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
          colors: {
            // Tema hijau zamrud + aksen amber
            brand: { 50:'#ecfdf5', 100:'#d1fae5', 200:'#a7f3d0', 500:'#10b981', 600:'#059669', 700:'#047857', 800:'#065f46', 900:'#064e3b' },
            accent: { amber:'#f59e0b', orange:'#f97316', sky:'#10b981' }
          }
        }
      }
    }
  </script>
  <style>
    html { font-size: 106.25%; } /* sedikit lebih besar agar teks nyaman dibaca */
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }
    ::-webkit-scrollbar-thumb:hover { background: #34d399; }
    @keyframes tabIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
    .tab-page:not(.hidden) { animation: tabIn .3s ease-out both; }
    tbody tr { transition: background-color .15s ease; }
    #desktop-sidebar { transition: margin .3s ease, opacity .3s ease; }
  </style>
</head>
<body class="text-slate-700 bg-slate-100/70 flex h-screen overflow-hidden">

  <!-- ==================== SIDEBAR ==================== -->
  <aside id="desktop-sidebar" class="hidden md:flex flex-col w-64 bg-white border-r border-slate-200/80 text-slate-700 flex-shrink-0 select-none z-20">
    <!-- Brand -->
    <div class="px-5 h-16 flex items-center justify-between border-b border-slate-100">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-sky-600 text-white flex items-center justify-center shadow-sm shadow-sky-600/25">
          <i data-lucide="library-big" class="w-5 h-5"></i>
        </div>
        <div class="leading-tight">
          <h1 class="font-extrabold text-sm text-slate-900 tracking-tight">Perpustakaan</h1>
          <p class="text-[11px] text-slate-600 font-bold">SMK N 1 METRO</p>
        </div>
      </div>
      <button onclick="toggleSidebar()" title="Sembunyikan Sidebar" class="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition-colors">
        <i data-lucide="chevrons-left" class="w-5 h-5"></i>
      </button>
    </div>

    <!-- Navigasi -->
    <div class="flex-1 overflow-y-auto py-5 px-3 space-y-6">
      <div>
        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2">Menu Utama</p>
        <div class="space-y-1">
          <button onclick="navigateTab('katalog')" id="nav-btn-katalog" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all text-slate-600 hover:bg-slate-100 hover:text-slate-900">
            <i data-lucide="book" class="w-[18px] h-[18px]"></i>
            <span>Katalog Buku</span>
          </button>
          <button onclick="navigateTab('anggota-dashboard')" id="nav-btn-anggota-dashboard" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all text-slate-600 hover:bg-slate-100 hover:text-slate-900">
            <i data-lucide="id-card" class="w-[18px] h-[18px]"></i>
            <span>Dashboard Anggota</span>
          </button>
        </div>
      </div>

      <div>
        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2">Layanan Sirkulasi</p>
        <div class="space-y-1">
          <button onclick="navigateTab('sirkulasi')" id="nav-btn-sirkulasi" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition-all bg-sky-50 text-sky-700 ring-1 ring-sky-100">
            <i data-lucide="arrow-left-right" class="w-[18px] h-[18px]"></i>
            <span>Transaksi & Peminjaman</span>
          </button>
          <button onclick="navigateTab('buku-hilang')" id="nav-btn-buku-hilang" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all text-slate-600 hover:bg-slate-100 hover:text-slate-900">
            <i data-lucide="alert-circle" class="w-[18px] h-[18px]"></i>
            <span>Buku Hilang / Rusak</span>
          </button>
        </div>
      </div>

      <div>
        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2">Administrasi</p>
        <div class="space-y-1">
          <button onclick="navigateTab('petugas')" id="nav-btn-petugas" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all text-slate-600 hover:bg-slate-100 hover:text-slate-900">
            <i data-lucide="users" class="w-[18px] h-[18px]"></i>
            <span>Kelola Siswa & Petugas</span>
          </button>
          <button onclick="navigateTab('pengaturan')" id="nav-btn-pengaturan" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all text-slate-600 hover:bg-slate-100 hover:text-slate-900">
            <i data-lucide="sliders-horizontal" class="w-[18px] h-[18px]"></i>
            <span>Pengaturan Sistem</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Waktu Realtime -->
    <div class="px-5 py-4 border-t border-slate-100 space-y-3 text-xs">
      <div class="flex items-start gap-3">
        <i data-lucide="calendar" class="w-4 h-4 text-sky-600 mt-0.5 flex-shrink-0"></i>
        <div>
          <p class="text-[11px] text-slate-400 font-medium">Hari Ini</p>
          <p id="sidebar-date" class="font-bold text-slate-800">-</p>
        </div>
      </div>
      <div class="flex items-center gap-3">
        <i data-lucide="clock" class="w-4 h-4 text-sky-600 flex-shrink-0"></i>
        <p id="sidebar-time" class="font-bold text-slate-800 font-mono">--:-- WIB</p>
      </div>
    </div>
  </aside>

  <!-- ==================== MAIN CONTENT AREA ==================== -->
  <div class="flex-1 flex flex-col h-full overflow-hidden bg-slate-50">
    
    <!-- Top Header Bar -->
    <header class="h-16 bg-white/85 backdrop-blur border-b border-slate-200/70 px-4 md:px-8 flex items-center justify-between flex-shrink-0 z-10">
      <div class="flex items-center gap-3">
        <!-- Tombol Buka / Singkirkan Sidebar untuk Desktop & Mobile -->
        <button onclick="toggleSidebar()" id="sidebar-toggle-btn" title="Toggle Sidebar" class="p-2 text-sky-700 bg-sky-50 hover:bg-sky-100 hover:text-sky-800 rounded-xl transition-all shadow-sm flex items-center justify-center">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>

        <div class="md:hidden flex items-center gap-2">
          <div class="w-9 h-9 rounded-xl bg-gradient-to-r from-sky-600 to-sky-600 text-white flex items-center justify-center font-extrabold text-xs shadow-sm">
            SMK
          </div>
          <div class="hidden sm:block">
            <span class="font-bold text-sm text-slate-800 block leading-tight">Perpus SMKN 1 Metro</span>
            <span class="text-[11px] text-sky-600 font-semibold">Cerdas & Berkualitas</span>
          </div>
        </div>

        <div class="hidden md:flex items-center gap-2 text-xs text-slate-500 font-medium">
          <span class="hover:text-sky-600 cursor-pointer flex items-center gap-1">
            <i data-lucide="home" class="w-3.5 h-3.5 text-sky-500"></i> Perpustakaan
          </span>
          <span class="text-slate-300">/</span>
          <span id="breadcrumb-current" class="text-sky-700 font-bold bg-sky-50 px-2 py-0.5 rounded-lg border border-sky-200">Transaksi &amp; Peminjaman</span>
        </div>
      </div>

      <!-- Quick Switch Role / User Profile -->
      <div class="flex items-center gap-3 sm:gap-4">
        <!-- TOMBOL PURE PEMINJAMAN JAM PELAJARAN (MENCOLOK & PRAKTIS) -->
        <a href="{{ route('pinjam.cepat') }}" title="Buka Form Khusus Pinjam Jam Pelajaran" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold shadow-sm shadow-sky-600/20 transition-all flex items-center gap-2">
          <i data-lucide="book-open-check" class="w-4 h-4"></i>
          <span class="hidden sm:inline">Pinjam Jam Pelajaran</span><span class="sm:hidden">Pinjam</span>
        </a>

        <!-- Indikator Halaman Petugas -->
        <div class="hidden lg:flex items-center gap-1.5 bg-slate-100 text-slate-600 px-3 py-1.5 rounded-xl text-xs font-semibold">
          <i data-lucide="shield" class="w-4 h-4 text-sky-600"></i>
          <span>Mode: Petugas Perpustakaan</span>
        </div>

        <!-- Notification Bell -->
        <button class="relative p-2 rounded-xl text-slate-500 hover:bg-sky-50 hover:text-sky-600 transition-colors">
          <i data-lucide="bell" class="w-5 h-5"></i>
          <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-amber-500 ring-2 ring-white "></span>
        </button>

        <!-- User Info Avatar & Menu Login / Logout -->
        @if(session()->has('user_id'))
        <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
          <img id="header-avatar" src="{{ session('user_avatar', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100') }}" class="w-9 h-9 rounded-full object-cover ring-2 ring-sky-500/30 shadow-sm" alt="Avatar">
          <div class="hidden sm:block text-left text-xs leading-tight">
            <p id="header-username" class="font-bold text-slate-800">{{ session('user_name', 'User') }}</p>
            <p id="header-role-text" class="text-[11px] text-sky-600 font-semibold uppercase">{{ session('user_role', 'Petugas') }}</p>
          </div>
          <form action="{{ route('logout') }}" method="POST" class="ml-1">
            @csrf
            <button type="submit" title="Keluar / Logout" class="p-2 text-rose-500 hover:bg-rose-50 rounded-xl transition-colors">
              <i data-lucide="log-out" class="w-4 h-4"></i>
            </button>
          </form>
        </div>
        @else
        <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
          <a href="{{ route('login') }}" class="px-3.5 py-1.5 bg-gradient-to-r from-sky-600 to-sky-600 hover:from-sky-700 hover:to-sky-700 text-white rounded-xl text-xs font-bold shadow flex items-center gap-1.5 transition-all">
            <i data-lucide="log-in" class="w-3.5 h-3.5"></i>
            <span>Masuk / Login</span>
          </a>
        </div>
        @endif
      </div>
    </header>

    <!-- Alert Success Flash Message -->
    @if(session('success'))
    <div class="m-4 mb-0 p-3 bg-gradient-to-r from-sky-50 to-sky-50 border border-sky-200 text-sky-800 text-xs font-semibold rounded-xl flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2.5">
        <div class="w-6 h-6 rounded-full bg-sky-500 text-white flex items-center justify-center">
          <i data-lucide="check" class="w-4 h-4"></i>
        </div>
        <span>{{ session('success') }}</span>
      </div>
      <button onclick="this.parentElement.remove()" class="text-sky-500 hover:text-sky-700 font-bold text-sm px-2">&times;</button>
    </div>
    @endif

    <!-- Dynamic Screens -->
    <main class="flex-1 overflow-y-auto p-4 md:p-6 pb-20 md:pb-6 relative" id="tab-container">

      <!-- ======================================================== -->
      <!-- TAB 1: KATALOG BUKU (LIVE SEARCH AJAX)                   -->
      <!-- ======================================================== -->
      <section id="tab-katalog" class="tab-page hidden space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
              <span>Katalog Buku Perpustakaan</span>
              
            </h2>
            <p class="text-xs text-slate-500 font-medium">Jelajahi dan temukan koleksi bahan pustaka SMKN 1 Metro secara instan.</p>
          </div>
          <button onclick="openModalTambahBuku()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-sky-600 to-sky-600 hover:from-sky-700 hover:to-sky-700 text-white rounded-xl text-xs font-bold shadow-sm hover:shadow-sm transition-all transform ">
            <i data-lucide="plus-circle" class="w-4 h-4"></i>
            <span>Tambah Buku Baru</span>
          </button>
        </div>

        <!-- Filter Card Cerah -->
        <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] space-y-3">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Search Input dengan Live AJAX Event -->
            <div class="relative sm:col-span-2 lg:col-span-1">
              <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-3.5 text-sky-500"></i>
              <input type="text" id="katalog-search-ajax" oninput="onKatalogSearchInput()" placeholder="Ketik judul, penulis, ISBN, barcode..." class="w-full pl-10 pr-9 py-2.5 text-xs rounded-xl border border-sky-200 focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-500 bg-sky-50/20 font-medium" />
              <div id="search-spinner" class="hidden absolute right-3 top-3">
                <i data-lucide="loader-2" class="w-4 h-4 text-sky-600 animate-spin"></i>
              </div>
            </div>

            <!-- Kategori -->
            <div>
              <select id="katalog-kategori-ajax" onchange="triggerSearchAjax()" class="w-full px-3 py-2.5 text-xs rounded-xl border border-sky-200 focus:outline-none focus:ring-2 focus:ring-sky-500/30 bg-white font-medium text-slate-700">
                <option value="">Semua Kategori & Jurusan</option>
                <option value="Akuntansi & Keuangan (AKL)">Akuntansi dan Keuangan Lembaga (AKL)</option>
                <option value="Bisnis Daring & Pemasaran (BDP)">Bisnis Daring dan Pemasaran (BDP)</option>
                <option value="Tata Kelola Perkantoran (OTKP)">Otomatisasi & Tata Kelola Perkantoran (OTKP)</option>
                <option value="Perhotelan">Perhotelan (HTL)</option>
                <option value="Tata Boga">Tata Boga (TBG)</option>
                <option value="Usaha Perjalanan Wisata (UPW)">Usaha Perjalanan Wisata (UPW)</option>
                <option value="Novel & Sastra">Novel, Fiksi & Sastra</option>
                <option value="Umum & Self Improvement">Umum & Pengembangan Diri</option>
              </select>
            </div>

            <!-- Status -->
            <div>
              <select id="katalog-status-ajax" onchange="triggerSearchAjax()" class="w-full px-3 py-2.5 text-xs rounded-xl border border-sky-200 focus:outline-none focus:ring-2 focus:ring-sky-500/30 bg-white font-medium text-slate-700">
                <option value="">Semua Status Stok</option>
                <option value="Tersedia">Tersedia (Bisa Dipinjam)</option>
                <option value="Habis">Habis (Stok 0)</option>
              </select>
            </div>

            <!-- Lokasi Rak & Reset -->
            <div class="flex items-center gap-2">
              <select id="katalog-rak-ajax" onchange="triggerSearchAjax()" class="w-full px-3 py-2.5 text-xs rounded-xl border border-sky-200 focus:outline-none focus:ring-2 focus:ring-sky-500/30 bg-white font-medium text-slate-700">
                <option value="">Semua Lokasi Rak</option>
                <option value="RAK-AKL-01">Rak AKL (Akuntansi)</option>
                <option value="RAK-BDP-01">Rak BDP (Pemasaran)</option>
                <option value="RAK-OTKP-02">Rak OTKP (Perkantoran)</option>
                <option value="RAK-HTL-01">Rak HTL (Perhotelan)</option>
                <option value="RAK-TBG-01">Rak TBG (Tata Boga)</option>
                <option value="RAK-UPW-01">Rak UPW (Pariwisata)</option>
                <option value="RAK-NVL-01">Rak Novel & Sastra</option>
                <option value="RAK-UMM-01">Rak Umum</option>
              </select>
              <button onclick="resetKatalogAjax()" title="Reset Filter" class="p-2.5 border border-sky-200 rounded-xl text-sky-600 hover:bg-sky-50 hover:border-sky-300 text-xs font-bold transition-all shadow-sm">
                <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
              </button>
            </div>
          </div>

          <!-- Quick Mobile Category Pills Berwarna Cerah Jurusan & Novel -->
          <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:hidden border-t border-slate-100 pt-2.5">
            <button onclick="quickFilterCategoryAjax('')" class="cat-pill-ajax px-3 py-1.5 text-xs rounded-full bg-sky-600 text-white font-bold whitespace-nowrap shadow-sm">Semua</button>
            <button onclick="quickFilterCategoryAjax('Akuntansi & Keuangan (AKL)')" class="cat-pill-ajax px-3 py-1.5 text-xs rounded-full bg-sky-50 text-sky-700 hover:bg-sky-100 font-bold whitespace-nowrap">AKL</button>
            <button onclick="quickFilterCategoryAjax('Bisnis Daring & Pemasaran (BDP)')" class="cat-pill-ajax px-3 py-1.5 text-xs rounded-full bg-sky-50 text-sky-700 hover:bg-sky-100 font-bold whitespace-nowrap">BDP</button>
            <button onclick="quickFilterCategoryAjax('Tata Kelola Perkantoran (OTKP)')" class="cat-pill-ajax px-3 py-1.5 text-xs rounded-full bg-sky-50 text-sky-700 hover:bg-sky-100 font-bold whitespace-nowrap">OTKP</button>
            <button onclick="quickFilterCategoryAjax('Perhotelan')" class="cat-pill-ajax px-3 py-1.5 text-xs rounded-full bg-sky-50 text-sky-700 hover:bg-sky-100 font-bold whitespace-nowrap">Perhotelan</button>
            <button onclick="quickFilterCategoryAjax('Tata Boga')" class="cat-pill-ajax px-3 py-1.5 text-xs rounded-full bg-sky-50 text-sky-700 hover:bg-sky-100 font-bold whitespace-nowrap">Tata Boga</button>
            <button onclick="quickFilterCategoryAjax('Usaha Perjalanan Wisata (UPW)')" class="cat-pill-ajax px-3 py-1.5 text-xs rounded-full bg-sky-50 text-sky-700 hover:bg-sky-100 font-bold whitespace-nowrap">UPW</button>
            <button onclick="quickFilterCategoryAjax('Novel & Sastra')" class="cat-pill-ajax px-3 py-1.5 text-xs rounded-full bg-amber-50 text-amber-800 hover:bg-amber-100 font-bold whitespace-nowrap">Novel/Sastra</button>
          </div>
        </div>

        <!-- Info Hasil Pencarian AJAX -->
        <div class="flex items-center justify-between text-xs px-1">
          <span class="text-slate-500 font-medium">
            Status pencarian: <strong id="ajax-result-status" class="text-sky-700 font-bold">Memuat {{ $bukuList->count() }} koleksi buku</strong>
          </span>
          <span class="text-[11px] text-amber-600 font-semibold bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200 flex items-center gap-1">
            <i data-lucide="zap" class="w-3 h-3 text-amber-500"></i> Hasil Otomatis (Tanpa Refresh Halaman)
          </span>
        </div>

        <!-- Desktop Table View -->
        <div class="hidden lg:block bg-white rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[11px]">
                  <th class="py-3.5 px-4">Cover & Judul</th>
                  <th class="py-3.5 px-3">Kode Barcode</th>
                  <th class="py-3.5 px-3">ISBN</th>
                  <th class="py-3.5 px-3">Penulis / Penerbit</th>
                  <th class="py-3.5 px-2 text-center">Tahun</th>
                  <th class="py-3.5 px-2 text-center">Kategori</th>
                  <th class="py-3.5 px-2 text-center">Rak</th>
                  <th class="py-3.5 px-2 text-center">Stok (Tersedia / Total)</th>
                  <th class="py-3.5 px-3 text-center">Status</th>
                  <th class="py-3.5 px-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="katalog-ajax-tbody" class="divide-y divide-slate-100 text-slate-700">
                @foreach($bukuList as $b)
                <tr class="hover:bg-sky-50/50 transition-colors">
                  <td class="py-3 px-4">
                    <div class="flex items-center gap-3">
                      <img src="{{ $b->cover_img ?? 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400' }}" alt="{{ $b->judul_buku }}" class="w-10 h-14 object-cover rounded-lg shadow border border-slate-200 flex-shrink-0">
                      <div>
                        <h4 class="font-bold text-slate-900 leading-snug line-clamp-1 hover:text-sky-600 transition-colors">{{ $b->judul_buku }}</h4>
                        <p class="text-[11px] text-slate-400">{{ $b->penerbit }} ({{ $b->tahun_terbit }})</p>
                      </div>
                    </div>
                  </td>
                  <td class="py-3 px-3 font-mono font-bold text-sky-700 bg-sky-50/50 rounded">{{ $b->kode_barcode }}</td>
                  <td class="py-3 px-3 font-mono text-slate-500 whitespace-nowrap">{{ $b->isbn }}</td>
                  <td class="py-3 px-3">
                    <p class="font-semibold text-slate-800">{{ $b->penulis }}</p>
                    <p class="text-[11px] text-slate-400">{{ $b->penerbit }}</p>
                  </td>
                  <td class="py-3 px-2 text-center font-bold text-slate-700">{{ $b->tahun_terbit }}</td>
                  <td class="py-3 px-2 text-center">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800">{{ $b->kategori }}</span>
                  </td>
                  <td class="py-3 px-2 text-center">
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold whitespace-nowrap bg-amber-50 text-amber-700 border border-amber-200">{{ $b->lokasi_rak }}</span>
                  </td>
                  <td class="py-3 px-2 text-center font-bold text-slate-800">
                    <span class="text-sky-700">{{ $b->stok_tersedia }}</span> / <span>{{ $b->stok_total }}</span>
                  </td>
                  <td class="py-3 px-3 text-center">
                    @if($b->stok_tersedia > 0)
                      <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800 border border-sky-300">Tersedia</span>
                    @else
                      <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-300">Habis</span>
                    @endif
                  </td>
                  <td class="py-3 px-3 text-center">
                    <button onclick="showDetailBukuModal({{ json_encode($b) }})" class="px-3 py-1.5 bg-sky-50 text-sky-700 hover:bg-sky-600 hover:text-white rounded-lg font-bold transition-all shadow-sm">
                      Detail
                    </button>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>

        <!-- Mobile & Tablet Card View -->
        <div id="katalog-ajax-cards" class="lg:hidden grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          @foreach($bukuList as $b)
          <div onclick="showDetailBukuModal({{ json_encode($b) }})" class="bg-white p-3.5 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] flex items-center justify-between gap-3 active:scale-[0.99] transition-transform cursor-pointer hover:border-sky-300">
            <div class="flex items-center gap-3">
              <img src="{{ $b->cover_img ?? 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400' }}" alt="{{ $b->judul_buku }}" class="w-12 h-16 object-cover rounded-xl shadow border border-slate-100 flex-shrink-0">
              <div class="space-y-1">
                <h4 class="font-bold text-xs text-slate-900 leading-tight line-clamp-1">{{ $b->judul_buku }}</h4>
                <p class="text-[11px] text-slate-400 font-medium">{{ $b->penulis }}</p>
                <div class="flex items-center gap-2 text-[11px]">
                  <span class="px-2 py-0.5 bg-amber-100 text-amber-800 font-bold rounded">{{ $b->lokasi_rak }}</span>
                  <span class="text-slate-600 font-semibold">Stok: <strong class="text-sky-700">{{ $b->stok_tersedia }}/{{ $b->stok_total }}</strong></span>
                </div>
              </div>
            </div>
            <div class="text-sky-500">
              <i data-lucide="chevron-right" class="w-5 h-5"></i>
            </div>
          </div>
          @endforeach
        </div>
      </section>

      <!-- ======================================================== -->
      <!-- ======================================================== -->
      <!-- TAB 2: DASHBOARD ANGGOTA                                 -->
      <!-- ======================================================== -->
      <section id="tab-anggota-dashboard" class="tab-page hidden space-y-6">
        <div>
          <h2 class="text-2xl font-black text-slate-900 tracking-tight">Dashboard Anggota</h2>
          <p class="text-xs text-slate-500 font-medium">Informasi keanggotaan dan statistik perpustakaan SMKN 1 Metro.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div class="lg:col-span-2 space-y-6">
            <!-- Profil Petugas yang Login -->
            <div class="bg-white p-6 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)]">
              <div class="flex items-center gap-2 font-bold text-sm text-slate-800 border-b border-slate-100 pb-3 mb-4">
                <i data-lucide="user" class="w-4 h-4 text-sky-600"></i>
                <span>Profil Petugas yang Sedang Login</span>
              </div>
              <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5">
                <div class="w-20 h-20 rounded-xl bg-sky-700 text-white flex items-center justify-center font-black text-2xl shadow-sm ring-4 ring-sky-100">
                  {{ strtoupper(substr(session('user_name', 'P'), 0, 1)) }}
                </div>
                <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs w-full">
                  <div>
                    <span class="text-slate-400 block text-[11px] font-medium">Nama Petugas</span>
                    <span class="font-extrabold text-sky-900 text-base">{{ session('user_name', 'Admin Perpustakaan') }}</span>
                  </div>
                  <div>
                    <span class="text-slate-400 block text-[11px] font-medium">Role / Jabatan</span>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-black bg-sky-100 text-sky-800 uppercase tracking-wide">{{ session('user_role', 'petugas') }}</span>
                  </div>
                  <div>
                    <span class="text-slate-400 block text-[11px] font-medium">Status Akses</span>
                    <span class="inline-flex items-center gap-1.5 mt-0.5 text-xs font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-full border border-sky-200">
                      <span class="w-2 h-2 rounded-full bg-sky-500 "></span>
                      Aktif &amp; Terautentikasi
                    </span>
                  </div>
                  <div>
                    <span class="text-slate-400 block text-[11px] font-medium">Sesi Login</span>
                    <span class="font-mono text-slate-700 font-semibold">{{ now()->format('d/m/Y H:i') }}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Kartu ID Digital Petugas -->
            <div class="bg-white p-6 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] space-y-4">
              <div class="flex items-center gap-2 font-bold text-sm text-slate-800 border-b border-slate-100 pb-3">
                <i data-lucide="credit-card" class="w-4 h-4 text-sky-600"></i>
                <span>Kartu ID Digital Petugas</span>
              </div>
              <div class="relative bg-gradient-to-br from-sky-700 via-sky-700 to-sky-900 text-white p-6 rounded-xl shadow-sm border border-white/20 overflow-hidden max-w-lg mx-auto">
                <div class="flex items-start justify-between relative z-10">
                  <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-sky-600 border border-white/30 flex items-center justify-center font-black text-white text-sm shadow-sm">SMK</div>
                    <div>
                      <h4 class="font-black text-sm tracking-wide">SMKN 1 METRO</h4>
                      <p class="text-[11px] text-amber-300 font-bold uppercase tracking-wider">Petugas Perpustakaan</p>
                    </div>
                  </div>
                  <span class="px-3 py-1 bg-sky-400 text-sky-950 rounded-full text-[11px] font-black flex items-center gap-1 shadow"><span class="w-1.5 h-1.5 rounded-full bg-sky-900"></span> AKTIF</span>
                </div>
                <div class="mt-6 flex items-end justify-between relative z-10">
                  <div>
                    <h3 class="text-lg font-black tracking-tight text-white">{{ session('user_name', 'Admin Perpustakaan') }}</h3>
                    <p class="text-xs text-sky-200 font-mono">Perpustakaan SMKN 1 Metro</p>
                    <span class="inline-block mt-2 px-2.5 py-0.5 bg-amber-400 text-sky-950 text-[11px] rounded-lg font-black uppercase shadow">{{ session('user_role', 'PETUGAS') }}</span>
                  </div>
                  <div class="bg-white p-2 rounded-xl shadow-sm flex flex-col items-center">
                    <svg id="member-barcode" class="w-36 h-12"></svg>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Statistik & Info -->
          <div class="space-y-5">
            <div class="bg-white p-5 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] space-y-4">
              <div class="flex items-center gap-2 font-bold text-sm text-slate-800 border-b border-slate-100 pb-3">
                <i data-lucide="bar-chart-2" class="w-4 h-4 text-sky-600"></i>
                <span>Statistik Perpustakaan</span>
              </div>
              <div class="space-y-2.5 text-xs">
                <div class="flex items-center justify-between p-3 rounded-xl bg-sky-50/60 border border-slate-200/70">
                  <span class="font-bold text-slate-700">Total Koleksi Buku</span>
                  <span class="text-lg font-black text-sky-700">{{ $bukuList->count() }}</span>
                </div>
                <div class="flex items-center justify-between p-3 rounded-xl bg-sky-50/60 border border-sky-100">
                  <span class="font-bold text-slate-700">Siswa Terdaftar</span>
                  <span class="text-lg font-black text-sky-700">{{ $anggotaList->where('role','siswa')->count() }}</span>
                </div>
                <div class="flex items-center justify-between p-3 rounded-xl bg-amber-50 border border-amber-200">
                  <span class="font-bold text-amber-900">Buku Dipinjam</span>
                  <span class="font-black text-amber-700 text-lg">{{ $transaksiList->where('status','dipinjam')->count() }}</span>
                </div>
                <div class="flex items-center justify-between p-3 rounded-xl bg-rose-50 border border-rose-100">
                  <span class="font-bold text-rose-700">Transaksi Terlambat</span>
                  <span class="font-black text-rose-700 text-lg">{{ $transaksiList->where('status','terlambat')->count() }}</span>
                </div>
              </div>
            </div>
            <div class="bg-sky-50 p-5 rounded-xl border border-sky-200 shadow-sm space-y-3">
              <div class="flex items-center gap-2 font-bold text-xs text-sky-900">
                <i data-lucide="key" class="w-4 h-4 text-sky-600"></i>
                <span>Panduan Akun Siswa</span>
              </div>
              <div class="space-y-2 text-xs">
                <div class="bg-white/80 rounded-xl p-3 border border-sky-100">
                  <span class="text-[11px] text-sky-700 font-bold block">Username Siswa:</span>
                  <span class="font-mono font-bold text-slate-800">Nama Lengkap Siswa</span>
                </div>
                <div class="bg-white/80 rounded-xl p-3 border border-sky-100">
                  <span class="text-[11px] text-sky-700 font-bold block">Password Semua Siswa:</span>
                  <span class="font-mono font-black text-sky-800 text-sm">1234567</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>


      <!-- ======================================================== -->
      <!-- TAB 3: KELOLA SISWA & PETUGAS (CRUD LENGKAP)             -->
      <!-- ======================================================== -->
      <section id="tab-petugas" class="tab-page hidden space-y-6">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
              <span>Kelola Siswa &amp; Petugas</span>
              
            </h2>
            <p class="text-xs text-slate-500 font-medium mt-1">Kelola akun siswa dan petugas perpustakaan SMKN 1 Metro.</p>
          </div>
          <div class="flex items-center gap-2 flex-wrap">
            <button onclick="openModalTambahAnggota()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-sky-600 hover:from-sky-600 hover:to-sky-700 text-white rounded-xl text-xs font-bold shadow-sm transition-all">
              <i data-lucide="user-plus" class="w-4 h-4"></i>
              <span>+ Daftarkan Siswa</span>
            </button>
            <button onclick="openModalTambahPetugas()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-sky-600 to-sky-600 hover:from-sky-700 hover:to-sky-700 text-white rounded-xl text-xs font-bold shadow-sm transition-all">
              <i data-lucide="shield-plus" class="w-4 h-4"></i>
              <span>+ Tambah Petugas</span>
            </button>
          </div>
        </div>

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="bg-sky-50 p-5 rounded-xl border border-sky-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-sky-500 text-white flex items-center justify-center shadow-sm">
              <i data-lucide="graduation-cap" class="w-6 h-6"></i>
            </div>
            <div>
              <p class="text-3xl font-black text-sky-700">{{ $anggotaList->where('role', 'siswa')->count() }}</p>
              <h4 class="text-xs font-bold text-slate-700">Total Siswa Terdaftar</h4>
              <p class="text-[11px] text-sky-700 font-medium">Password universal: <strong class="font-black">1234567</strong></p>
            </div>
          </div>
          <div class="bg-sky-50 p-5 rounded-xl border border-sky-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-sky-600 text-white flex items-center justify-center shadow-sm">
              <i data-lucide="shield-check" class="w-6 h-6"></i>
            </div>
            <div>
              <p class="text-3xl font-black text-sky-700">{{ $petugasList->count() }}</p>
              <h4 class="text-xs font-bold text-slate-700">Total Petugas Perpustakaan</h4>
              <p class="text-[11px] text-slate-500 font-medium">Pengelola buku &amp; sirkulasi</p>
            </div>
          </div>
        </div>

        <!-- ==================== TABEL SISWA ==================== -->
        <div class="bg-white rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] overflow-hidden">
          <!-- Header Tabel Siswa -->
          <div class="p-4 bg-gradient-to-r from-sky-50 to-sky-50 border-b border-sky-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-xl bg-sky-500 text-white flex items-center justify-center">
                <i data-lucide="users" class="w-4 h-4"></i>
              </div>
              <div>
                <h3 class="font-extrabold text-sm text-slate-800">Daftar Akun Siswa</h3>
                <p class="text-[11px] text-slate-500">Username = Nama Lengkap &bull; Password = <strong class="text-sky-700">1234567</strong></p>
              </div>
            </div>

            <!-- Controls: Dropdown Tampilkan Data + Filter Kelas + Search -->
            <div class="flex items-center gap-2 flex-wrap">
              <!-- Dropdown Jumlah Baris (Tampilkan Sedikit / Banyak) -->
              <div class="flex items-center gap-1.5 bg-white border border-slate-200 rounded-xl px-2.5 py-1.5 shadow-sm text-xs">
                <span class="text-[11px] text-slate-500 font-medium">Tampilkan:</span>
                <select id="per-page-siswa" onchange="changePerPageSiswa()" class="text-xs font-bold text-slate-700 bg-transparent focus:outline-none cursor-pointer">
                  <option value="5">5 baris (Sedikit)</option>
                  <option value="10" selected>10 baris</option>
                  <option value="25">25 baris</option>
                  <option value="50">50 baris</option>
                  <option value="all">Semua (Banyak)</option>
                </select>
              </div>

              <!-- Filter Kelas -->
              <div class="bg-white border border-slate-200 rounded-xl px-2 py-1.5 shadow-sm">
                <select id="filter-kelas-siswa" onchange="filterSiswaTable()" class="text-xs font-semibold text-slate-700 bg-transparent focus:outline-none cursor-pointer max-w-[130px]">
                  <option value="">Semua Kelas</option>
                  <option value="AKL">AKL</option>
                  <option value="BDP">BDP</option>
                  <option value="OTKP">OTKP</option>
                  <option value="HTL">HTL</option>
                  <option value="TBG">TBG</option>
                  <option value="UPW">UPW</option>
                </select>
              </div>

              <!-- Live Search -->
              <div class="relative">
                <i data-lucide="search" class="w-3.5 h-3.5 absolute left-2.5 top-2.5 text-slate-400"></i>
                <input type="text" id="search-siswa" oninput="filterSiswaTable()" placeholder="Cari nama / NIS / kelas..." class="pl-8 pr-3 py-1.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500/30 w-44 sm:w-52 bg-white">
              </div>

              <span class="text-[11px] text-slate-500 whitespace-nowrap hidden sm:inline">Total: <strong class="text-sky-700" id="count-siswa">{{ $anggotaList->where('role','siswa')->count() }}</strong></span>
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs" id="table-siswa">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                  <th class="py-3 px-4">No</th>
                  <th class="py-3 px-4">Nama Lengkap (Username)</th>
                  <th class="py-3 px-4">NIS / NISN</th>
                  <th class="py-3 px-4">Kelas / Jurusan</th>
                  <th class="py-3 px-3 text-center">Status</th>
                  <th class="py-3 px-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 text-slate-700" id="tbody-siswa">
                @forelse($anggotaList->where('role','siswa') as $index => $a)
                <tr class="hover:bg-sky-50/40 transition-colors row-siswa" data-nama="{{ strtolower($a->nama_lengkap) }}" data-nis="{{ strtolower($a->nis_nip) }}" data-kelas="{{ strtolower($a->kelas_jabatan) }}">
                  <td class="py-3 px-4 text-slate-400 font-semibold">{{ $index + 1 }}</td>
                  <td class="py-3 px-4">
                    <div class="flex items-center gap-2.5">
                      <div class="w-8 h-8 rounded-xl bg-sky-600 text-white flex items-center justify-center font-black text-xs flex-shrink-0 shadow-sm">
                        {{ strtoupper(substr($a->nama_lengkap, 0, 1)) }}
                      </div>
                      <div>
                        <p class="font-bold text-slate-900">{{ $a->nama_lengkap }}</p>
                        <p class="text-[11px] text-slate-400">Login: nama lengkap &bull; pass: 1234567</p>
                      </div>
                    </div>
                  </td>
                  <td class="py-3 px-4 font-mono font-bold text-sky-700 text-[11px]">{{ $a->nis_nip }}</td>
                  <td class="py-3 px-4">
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-sky-50 text-sky-800 border border-slate-200/70">{{ $a->kelas_jabatan ?? '-' }}</span>
                  </td>
                  <td class="py-3 px-3 text-center">
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800 border border-sky-200">Aktif</span>
                  </td>
                  <td class="py-3 px-3 text-center">
                    <div class="flex items-center justify-center gap-1.5">
                      <button onclick="openEditSiswa({{ json_encode($a) }})" class="p-1.5 text-sky-600 hover:bg-sky-100 rounded-lg transition-colors border border-sky-200" title="Edit Siswa">
                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                      </button>
                      <form action="{{ route('perpus.anggota.destroy', $a->nis_nip) }}" method="POST" onsubmit="return confirm('Hapus akun siswa {{ $a->nama_lengkap }}? Data tidak bisa dipulihkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-100 rounded-lg transition-colors border border-rose-200" title="Hapus Siswa">
                          <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="py-10 text-center text-slate-400 italic">
                    <div class="flex flex-col items-center gap-2">
                      <i data-lucide="users" class="w-8 h-8 text-slate-200"></i>
                      <span>Belum ada siswa terdaftar.</span>
                      <button onclick="openModalTambahAnggota()" class="mt-1 px-4 py-2 bg-sky-500 text-white rounded-xl text-xs font-bold">+ Daftarkan Siswa Pertama</button>
                    </div>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <!-- Pagination / Info Bawah Tabel Siswa -->
          <div class="p-3.5 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <span class="text-slate-500 font-medium" id="info-pagination-siswa">
              Menampilkan data siswa
            </span>
            <div class="flex items-center gap-1.5" id="pagination-controls-siswa">
              <!-- Diisi tombol navigasi halaman oleh JavaScript -->
            </div>
          </div>
        </div>
        <!-- ==================== TABEL PETUGAS ==================== -->
        <div class="bg-white rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] overflow-hidden">
          <!-- Header Tabel Petugas -->
          <div class="p-4 bg-slate-50/70 border-b border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-xl bg-sky-600 text-white flex items-center justify-center">
                <i data-lucide="shield" class="w-4 h-4"></i>
              </div>
              <div>
                <h3 class="font-extrabold text-sm text-slate-800">Daftar Akun Petugas Perpustakaan</h3>
                <p class="text-[11px] text-slate-500">Pengelola sistem perpustakaan SMKN 1 Metro</p>
              </div>
            </div>
            <span class="text-[11px] text-slate-500">Total: <strong class="text-sky-700">{{ $petugasList->count() }}</strong> petugas</span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                  <th class="py-3 px-4">ID</th>
                  <th class="py-3 px-4">Nama Petugas</th>
                  <th class="py-3 px-4">Username Login</th>
                  <th class="py-3 px-3 text-center">Peran</th>
                  <th class="py-3 px-3 text-center">Status</th>
                  <th class="py-3 px-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($petugasList as $p)
                <tr class="hover:bg-sky-50/40 transition-colors">
                  <td class="py-3 px-4 font-mono font-bold text-sky-700 text-[11px]">PTG{{ str_pad($p->id_petugas, 3, '0', STR_PAD_LEFT) }}</td>
                  <td class="py-3 px-4">
                    <div class="flex items-center gap-2.5">
                      <div class="w-8 h-8 rounded-xl bg-sky-600 text-white flex items-center justify-center font-black text-xs flex-shrink-0 shadow-sm">
                        {{ strtoupper(substr($p->nama_petugas, 0, 1)) }}
                      </div>
                      <span class="font-bold text-slate-900">{{ $p->nama_petugas }}</span>
                    </div>
                  </td>
                  <td class="py-3 px-4 font-mono text-slate-500 text-[11px]">{{ $p->username }}</td>
                  <td class="py-3 px-3 text-center">
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-black {{ $p->role === 'admin' ? 'bg-purple-100 text-purple-800 border border-purple-200' : 'bg-sky-100 text-sky-800 border border-sky-200' }} uppercase">
                      {{ $p->role === 'admin' ? 'Admin' : 'Petugas' }}
                    </span>
                  </td>
                  <td class="py-3 px-3 text-center">
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $p->status_aktif === 'Aktif' ? 'bg-sky-100 text-sky-800 border border-sky-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                      {{ $p->status_aktif }}
                    </span>
                  </td>
                  <td class="py-3 px-3 text-center">
                    <div class="flex items-center justify-center gap-1.5">
                      <button onclick="openEditPetugas({{ json_encode($p) }})" class="p-1.5 text-sky-600 hover:bg-sky-100 rounded-lg transition-colors border border-sky-200" title="Edit Petugas">
                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                      </button>
                      @if($p->id_petugas != session('user_id'))
                      <form action="{{ route('perpus.petugas.destroy', $p->id_petugas) }}" method="POST" onsubmit="return confirm('Hapus akun petugas {{ $p->nama_petugas }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-100 rounded-lg transition-colors border border-rose-200" title="Hapus Petugas">
                          <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        </button>
                      </form>
                      @else
                      <span class="p-1.5 text-slate-300 rounded-lg border border-slate-100" title="Tidak bisa hapus akun sendiri">
                        <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                      </span>
                      @endif
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="py-8 text-center text-slate-400 italic">Belum ada petugas terdaftar.</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- ======================================================== -->
      <!-- TAB 4: TRANSAKSI SIRKULASI & DETAIL PEMINJAMAN           -->
      <!-- ======================================================== -->
      <section id="tab-sirkulasi" class="tab-page space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight flex flex-wrap items-center gap-2.5">
              <span>Transaksi & Riwayat Peminjaman</span>
              <span class="whitespace-nowrap text-xs font-bold text-sky-700 bg-sky-100 px-3 py-1 rounded-full border border-sky-200 flex items-center gap-1.5">
                <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                <span>Data Real-time</span>
              </span>
            </h2>
            <p class="text-xs text-slate-500 font-medium mt-1">Daftar sirkulasi peminjaman buku jam pelajaran dan status pengembalian buku siswa.</p>
          </div>
          <div class="flex items-center gap-2">
            <a href="{{ route('pinjam.cepat') }}" class="px-4 py-2.5 bg-sky-600 hover:from-sky-600 hover:to-sky-700 text-white rounded-xl text-xs font-extrabold shadow-sm hover:shadow-sm transition flex items-center gap-2">
              <i data-lucide="plus-circle" class="w-4 h-4"></i>
              <span>+ Form Pinjam Jam Pelajaran</span>
            </a>
          </div>
        </div>

        <!-- Kartu Statistik Sirkulasi -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div class="bg-white p-5 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center font-bold">
              <i data-lucide="arrow-down-left" class="w-6 h-6"></i>
            </div>
            <div>
              <p class="text-2xl font-black text-slate-800">{{ $transaksiList->where('status', 'dipinjam')->count() }}</p>
              <h4 class="text-xs font-bold text-slate-600">Dipinjam</h4>
              <p class="text-[11px] text-slate-400">Transaksi aktif</p>
            </div>
          </div>
          <div class="bg-white p-5 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center font-bold">
              <i data-lucide="check-circle-2" class="w-6 h-6"></i>
            </div>
            <div>
              <p class="text-2xl font-black text-slate-800">{{ $transaksiList->where('status', 'dikembalikan')->count() }}</p>
              <h4 class="text-xs font-bold text-slate-600">Dikembalikan</h4>
              <p class="text-[11px] text-slate-400">Peminjaman selesai</p>
            </div>
          </div>
          <div class="bg-white p-5 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold">
              <i data-lucide="alert-circle" class="w-6 h-6"></i>
            </div>
            <div>
              <p class="text-2xl font-black text-slate-800">{{ $transaksiList->where('status', 'terlambat')->count() }}</p>
              <h4 class="text-xs font-bold text-slate-600">Terlambat</h4>
              <p class="text-[11px] text-rose-500 font-semibold">Perlu tindak lanjut sanksi edukatif</p>
            </div>
          </div>
        </div>

        <!-- Filter & Search Peminjaman -->
        <div class="bg-white p-4 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] flex flex-col sm:flex-row gap-3 items-center justify-between">
          <div class="relative w-full sm:w-80">
            <i data-lucide="search" class="w-4 h-4 absolute left-3 top-3 text-slate-400"></i>
            <input type="text" id="search-peminjaman" onkeyup="filterTabelPeminjaman()" placeholder="Cari nama siswa, buku, kode..." class="w-full pl-9 pr-3 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500/30">
          </div>
          <div class="flex items-center gap-2 w-full sm:w-auto">
            <select id="filter-status-peminjaman" onchange="filterTabelPeminjaman()" class="text-xs border border-slate-200 rounded-xl px-3 py-2 bg-white font-medium focus:outline-none">
              <option value="">Semua Status</option>
              <option value="dipinjam">Sedang Dipinjam</option>
              <option value="dikembalikan">Sudah Dikembalikan</option>
              <option value="terlambat">Terlambat</option>
            </select>
            <span class="text-xs text-slate-500 font-semibold px-2">Total: <strong class="text-sky-700 font-bold" id="total-count-pinjam">{{ $transaksiList->count() }}</strong></span>
          </div>
        </div>

        <!-- Tabel Detail Peminjaman & Transaksi Sirkulasi -->
        <div class="bg-white rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left text-sm" id="table-peminjaman-data">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[11px]">
                  <th class="py-3.5 pl-5 pr-2 w-12">No</th>
                  <th class="py-3.5 px-3">Peminjam</th>
                  <th class="py-3.5 px-3">Buku</th>
                  <th class="py-3.5 px-3">Jadwal</th>
                  <th class="py-3.5 px-3 text-center">Status</th>
                  <th class="py-3.5 pl-3 pr-5 text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($transaksiList as $index => $trx)
                @php
                  $isJamPelajaran = str_starts_with($trx->kode_transaksi, 'JP-');
                  $detailPertama = $trx->detailTransaksi->first();
                  $buku = $detailPertama->buku ?? null;
                  $totalBuku = $trx->detailTransaksi->sum('jumlah');
                @endphp
                <tr class="hover:bg-sky-50/40 row-peminjaman-item" data-status="{{ $trx->status }}">
                  <td class="py-3.5 pl-5 pr-2 font-semibold text-slate-400">{{ $index + 1 }}</td>

                  <!-- Peminjam + kode transaksi -->
                  <td class="py-3.5 px-3">
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-full bg-sky-100 text-sky-700 font-bold flex items-center justify-center text-xs flex-shrink-0">
                        {{ strtoupper(substr($trx->anggota->nama_lengkap ?? 'U', 0, 1)) }}
                      </div>
                      <div class="min-w-0">
                        <p class="font-bold text-slate-900 cell-nama leading-tight">{{ $trx->anggota->nama_lengkap ?? 'Umum' }}</p>
                        <p class="text-[11px] text-slate-500">{{ $trx->anggota->kelas_jabatan ?? '-' }} <span class="text-slate-300">•</span> <span class="font-mono">{{ $trx->nis_nip }}</span></p>
                        <p class="mt-0.5 flex items-center gap-1.5">
                          <span class="font-mono text-[11px] font-semibold text-slate-500">{{ $trx->kode_transaksi }}</span>
                          @if($isJamPelajaran)
                            <span class="text-[11px] font-bold uppercase text-sky-700 bg-sky-50 px-1.5 rounded border border-sky-200">Jam Pelajaran</span>
                          @endif
                        </p>
                      </div>
                    </div>
                  </td>

                  <!-- Buku -->
                  <td class="py-3.5 px-3">
                    @if($buku)
                      <div class="flex items-center gap-3">
                        <img src="{{ $buku->cover_img ?? 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=100' }}" alt="cover" class="w-9 h-12 object-cover rounded-lg shadow-sm ring-1 ring-slate-200 flex-shrink-0">
                        <div class="min-w-0">
                          <p class="font-bold text-slate-900 leading-snug line-clamp-1 cell-judul">{{ $buku->judul_buku }}</p>
                          <p class="text-[11px] text-slate-500">{{ $buku->kategori }} • {{ $buku->lokasi_rak }}</p>
                          @if($totalBuku > 1)
                            <span class="inline-block mt-0.5 text-[11px] font-bold text-sky-700 bg-sky-50 px-1.5 rounded-full">+{{ $totalBuku - 1 }} buku lainnya</span>
                          @endif
                        </div>
                      </div>
                    @else
                      <span class="text-slate-400 italic">Buku tidak ditemukan</span>
                    @endif
                  </td>

                  <!-- Jadwal -->
                  <td class="py-3.5 px-3 whitespace-nowrap">
                    <p class="text-[11px] text-slate-400">Pinjam</p>
                    <p class="font-medium text-slate-700 leading-tight">{{ date('d/m/Y', strtotime($trx->tanggal_pinjam)) }}</p>
                    <p class="text-[11px] text-slate-400 mt-1">Jatuh tempo</p>
                    <p class="font-bold leading-tight {{ $trx->status === 'terlambat' ? 'text-rose-600' : 'text-slate-800' }}">
                      {{ date('d/m/Y', strtotime($trx->tanggal_jatuh_tempo)) }}
                      @if($isJamPelajaran)<span class="text-[11px] font-semibold text-amber-600">(hari ini)</span>@endif
                    </p>
                  </td>

                  <!-- Status -->
                  <td class="py-3.5 px-3 text-center">
                    @if($trx->status === 'dipinjam')
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 ring-1 ring-amber-200"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Dipinjam</span>
                    @elseif($trx->status === 'dikembalikan')
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-50 text-sky-700 ring-1 ring-sky-200"><span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>Dikembalikan</span>
                    @else
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 ring-1 ring-rose-200"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Terlambat</span>
                    @endif
                  </td>

                  <!-- Aksi -->
                  <td class="py-3.5 pl-3 pr-5">
                    <div class="flex items-center justify-end gap-2">
                      <button type="button" onclick="bukaModalDetailPeminjaman({{ json_encode($trx) }})" class="p-2 text-slate-500 hover:text-sky-700 hover:bg-sky-50 rounded-lg transition-colors" title="Lihat Rincian Lengkap">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                      </button>
                      @if($trx->status === 'dipinjam')
                      <form action="{{ route('perpus.transaksi.kembali', $trx->id_transaksi) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian buku untuk transaksi ini?')">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 bg-sky-600 hover:bg-sky-700 text-white rounded-lg text-xs font-bold shadow-sm transition flex items-center gap-1" title="Tandai Sudah Dikembalikan">
                          <i data-lucide="check" class="w-3.5 h-3.5"></i>
                          <span>Kembali</span>
                        </button>
                      </form>
                      @endif
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="py-12 text-center text-slate-400">
                    <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                    Belum ada riwayat peminjaman buku.
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- ======================================================== -->
      <!-- TAB 5: BUKU HILANG / RUSAK                               -->
      <!-- ======================================================== -->
      <section id="tab-buku-hilang" class="tab-page hidden space-y-6">
        <div>
          <h2 class="text-2xl font-black text-slate-900 tracking-tight">Buku Hilang / Rusak</h2>
          <p class="text-xs text-slate-500 font-medium">Laporan insiden kehilangan atau kerusakan berat dan status penggantian.</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
          <div class="bg-white p-5 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)]">
            <span class="text-xs text-slate-500 font-bold">Total Kasus</span>
            <p class="text-2xl font-black text-slate-900 mt-1">{{ $kasusList->count() }}</p>
          </div>
          <div class="bg-white p-5 rounded-xl border border-rose-200 bg-rose-50/30 shadow-sm">
            <span class="text-xs text-rose-600 font-bold">Belum Lunas</span>
            <p class="text-2xl font-black text-rose-600 mt-1">{{ $kasusList->where('status_penyelesaian', 'Belum Lunas')->count() }}</p>
          </div>
          <div class="bg-white p-5 rounded-xl border border-amber-200 bg-amber-50/30 shadow-sm">
            <span class="text-xs text-amber-700 font-bold">Sudah Diganti</span>
            <p class="text-2xl font-black text-amber-700 mt-1">{{ $kasusList->where('status_penyelesaian', 'Sudah Diganti')->count() }}</p>
          </div>
          <div class="bg-white p-5 rounded-xl border border-sky-200 bg-sky-50/30 shadow-sm">
            <span class="text-xs text-sky-700 font-bold">Selesai</span>
            <p class="text-2xl font-black text-sky-700 mt-1">{{ $kasusList->where('status_penyelesaian', 'Selesai')->count() }}</p>
          </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] overflow-hidden">
          <table class="w-full text-left text-xs">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[11px]">
                <th class="py-3.5 px-4">ID Kasus</th>
                <th class="py-3.5 px-3">Buku Terkait</th>
                <th class="py-3.5 px-3">Tanggal Laporan</th>
                <th class="py-3.5 px-3 text-center">Jenis Kasus</th>
                <th class="py-3.5 px-3 text-right">Biaya Ganti</th>
                <th class="py-3.5 px-3 text-center">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
              @foreach($kasusList as $k)
              <tr class="hover:bg-sky-50/50">
                <td class="py-3 px-4 font-mono font-bold text-sky-700">HLG-{{ str_pad($k->id_hilang, 5, '0', STR_PAD_LEFT) }}</td>
                <td class="py-3 px-3 font-bold text-slate-900">{{ $k->buku->judul_buku ?? 'Buku' }}</td>
                <td class="py-3 px-3 text-slate-500 font-medium">{{ $k->tanggal_laporan }}</td>
                <td class="py-3 px-3 text-center">
                  <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black {{ $k->jenis_kasus === 'Hilang' ? 'bg-amber-100 text-amber-800' : 'bg-purple-100 text-purple-800' }}">
                    {{ $k->jenis_kasus }}
                  </span>
                </td>
                <td class="py-3 px-3 text-right font-black text-slate-800">Rp {{ number_format($k->biaya_ganti, 0, ',', '.') }}</td>
                <td class="py-3 px-3 text-center">
                  <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800">
                    {{ $k->status_penyelesaian }}
                  </span>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </section>

      <!-- ======================================================== -->
      <!-- TAB 6: PENGATURAN KEBIJAKAN PERPUSTAKAAN SEKOLAH (BEBAS DENDA UANG) -->
      <!-- ======================================================== -->
      <section id="tab-pengaturan" class="tab-page hidden space-y-6">
        <div>
          <h2 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
            <span>Pengaturan Kebijakan Perpustakaan</span>
            
          </h2>
          <p class="text-xs text-slate-500 font-medium">Konfigurasi batas peminjaman siswa, sanksi edukatif, dan identitas resmi SMKN 1 Metro.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] space-y-5">
            <form action="{{ route('perpus.pengaturan.update') }}" method="POST" class="space-y-4">
              @csrf

              <!-- Bagian 1: Kebijakan Pinjam Siswa -->
              <div class="flex items-center gap-2 font-bold text-sm text-slate-800 border-b border-slate-100 pb-2">
                <i data-lucide="book-open" class="w-4 h-4 text-sky-600"></i>
                <span>1. Kebijakan Peminjaman & Sanksi Edukatif</span>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                  <label class="block font-bold text-xs text-slate-700">Lama Pinjam Buku Reguler *</label>
                  <div class="flex items-center">
                    <input type="number" name="lama_pinjam_hari" value="{{ $pengaturan->lama_pinjam_hari ?? 7 }}" min="1" max="30" class="w-full px-3 py-2.5 text-xs border border-slate-200 rounded-l-xl focus:outline-none focus:ring-2 focus:ring-sky-500/20 font-bold" />
                    <span class="px-3 py-2.5 bg-sky-50 border border-l-0 border-slate-200 text-xs text-sky-700 font-bold rounded-r-xl">hari</span>
                  </div>
                  <span class="text-[11px] text-slate-400 block">Jangka waktu pinjam bawa pulang</span>
                </div>

                <div class="space-y-1.5">
                  <label class="block font-bold text-xs text-slate-700">Maksimal Buku per Siswa *</label>
                  <div class="flex items-center">
                    <input type="number" name="max_pinjam_buku" value="{{ $pengaturan->max_pinjam_buku ?? 3 }}" min="1" max="10" class="w-full px-3 py-2.5 text-xs border border-slate-200 rounded-l-xl focus:outline-none focus:ring-2 focus:ring-sky-500/20 font-bold" />
                    <span class="px-3 py-2.5 bg-sky-50 border border-l-0 border-slate-200 text-xs text-sky-700 font-bold rounded-r-xl">eksemplar</span>
                  </div>
                  <span class="text-[11px] text-slate-400 block">Batas pinjam serentak per siswa</span>
                </div>
              </div>

              <div class="space-y-1.5">
                <label class="block font-bold text-xs text-slate-700">Kebijakan Sanksi Keterlambatan (Edukatif & Non-Uang) *</label>
                <select name="sanksi_keterlambatan" class="w-full px-3 py-2.5 text-xs border border-slate-200 rounded-xl bg-white font-medium focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                  <option value="Skorsing Pinjam Sementara (3 Hari)" {{ ($pengaturan->sanksi_keterlambatan ?? '') === 'Skorsing Pinjam Sementara (3 Hari)' ? 'selected' : '' }}>Skorsing Pinjam Sementara (3 Hari)</option>
                  <option value="Tugas Resume / Rangkuman Buku Literasi" {{ ($pengaturan->sanksi_keterlambatan ?? '') === 'Tugas Resume / Rangkuman Buku Literasi' ? 'selected' : '' }}>Tugas Resume / Rangkuman Buku Literasi</option>
                  <option value="Membantu Menata dan Merapikan Rak Perpustakaan (15 Menit)" {{ ($pengaturan->sanksi_keterlambatan ?? '') === 'Membantu Menata dan Merapikan Rak Perpustakaan (15 Menit)' ? 'selected' : '' }}>Membantu Menata dan Merapikan Rak Perpustakaan (15 Menit)</option>
                  <option value="Teguran Lisan & Pemberitahuan ke Wali Kelas" {{ ($pengaturan->sanksi_keterlambatan ?? '') === 'Teguran Lisan & Pemberitahuan ke Wali Kelas' ? 'selected' : '' }}>Teguran Lisan & Pemberitahuan ke Wali Kelas</option>
                  <option value="Skorsing Pinjam Sementara & Tugas Literasi" {{ ($pengaturan->sanksi_keterlambatan ?? 'Skorsing Pinjam Sementara & Tugas Literasi') === 'Skorsing Pinjam Sementara & Tugas Literasi' ? 'selected' : '' }}>Skorsing Pinjam Sementara & Tugas Literasi (Standar)</option>
                </select>
                <span class="text-[11px] text-sky-700 font-semibold flex items-center gap-1 mt-0.5">
                  <i data-lucide="check" class="w-3 h-3"></i>
                  Sistem sekolah bebas pungutan denda uang tunai
                </span>
              </div>

              <!-- Bagian 2: Profil & Pejabat Perpustakaan -->
              <div class="flex items-center gap-2 font-bold text-sm text-slate-800 border-b border-slate-100 pt-3 pb-2">
                <i data-lucide="landmark" class="w-4 h-4 text-sky-600"></i>
                <span>2. Profil Resmi Perpustakaan Sekolah</span>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5 sm:col-span-2">
                  <label class="block font-bold text-xs text-slate-700">Nama Resmi Perpustakaan *</label>
                  <input type="text" name="nama_perpustakaan" value="{{ $pengaturan->nama_perpustakaan ?? 'Perpustakaan Cerdas SMKN 1 Metro' }}" required class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl font-medium focus:ring-2 focus:ring-sky-500/20" />
                </div>
                <div class="space-y-1.5">
                  <label class="block font-bold text-xs text-slate-700">Nama Kepala Perpustakaan *</label>
                  <input type="text" name="kepala_perpustakaan" value="{{ $pengaturan->kepala_perpustakaan ?? 'Dra. Siti Aminah, M.Pd.' }}" required class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl font-medium focus:ring-2 focus:ring-sky-500/20" />
                </div>
                <div class="space-y-1.5">
                  <label class="block font-bold text-xs text-slate-700">NIP Kepala Perpustakaan *</label>
                  <input type="text" name="nip_kepala" value="{{ $pengaturan->nip_kepala ?? '196908151994032002' }}" required class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl font-mono focus:ring-2 focus:ring-sky-500/20" />
                </div>
                <div class="space-y-1.5 sm:col-span-2">
                  <label class="block font-bold text-xs text-slate-700">Jam Operasional Layanan *</label>
                  <input type="text" name="jam_layanan" value="{{ $pengaturan->jam_layanan ?? '07.00 - 15.30 WIB (Senin - Jumat)' }}" required class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl font-medium focus:ring-2 focus:ring-sky-500/20" />
                </div>
              </div>

              <div class="pt-3 border-t border-slate-100 flex items-center justify-end">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-sky-600 to-sky-600 hover:from-sky-700 hover:to-sky-700 text-white rounded-xl text-xs font-bold shadow-sm flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4"></i>
                  <span>Simpan Kebijakan Perpustakaan</span>
                </button>
              </div>
            </form>
          </div>

          <!-- Ringkasan Info Kebijakan Aktif -->
          <div class="space-y-4">
            <div class="bg-white p-6 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] space-y-4">
              <div class="flex items-center gap-2 font-bold text-xs uppercase tracking-wider text-slate-800 border-b border-slate-100 pb-2">
                <i data-lucide="shield-alert" class="w-4 h-4 text-sky-600"></i>
                <span>Ringkasan Aturan Aktif</span>
              </div>
              <div class="space-y-3 text-xs">
                <div class="p-3 bg-sky-50 border border-slate-200/70 rounded-xl">
                  <span class="text-sky-700 text-[11px] block font-bold">Lama Pinjam Reguler</span>
                  <span class="text-lg font-black text-sky-900">{{ $pengaturan->lama_pinjam_hari ?? 7 }} hari</span>
                </div>
                <div class="p-3 bg-sky-50 border border-sky-100 rounded-xl">
                  <span class="text-sky-700 text-[11px] block font-bold">Batas Maksimal Buku Siswa</span>
                  <span class="text-lg font-black text-sky-900">{{ $pengaturan->max_pinjam_buku ?? 3 }} buku</span>
                </div>
                <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl">
                  <span class="text-amber-800 text-[11px] block font-bold">Sanksi Edukatif Siswa</span>
                  <span class="text-xs font-bold text-amber-950 block mt-1 leading-snug">{{ $pengaturan->sanksi_keterlambatan ?? 'Skorsing Pinjam Sementara & Tugas Literasi' }}</span>
                </div>
              </div>
            </div>

            <!-- Kartu Info Sekolah -->
            <div class="bg-gradient-to-br from-sky-700 to-sky-800 p-5 rounded-xl text-white shadow-sm space-y-2.5">
              <div class="flex items-center gap-2 font-bold text-xs text-amber-300">
                <i data-lucide="school" class="w-4 h-4"></i>
                <span>Identitas Penanggung Jawab</span>
              </div>
              <div class="text-xs space-y-1">
                <p class="font-extrabold text-sm">{{ $pengaturan->kepala_perpustakaan ?? 'Dra. Siti Aminah, M.Pd.' }}</p>
                <p class="text-sky-200 font-mono text-[11px]">NIP: {{ $pengaturan->nip_kepala ?? '196908151994032002' }}</p>
                <p class="text-[11px] text-sky-100 pt-1 border-t border-white/20">Jam Layanan: {{ $pengaturan->jam_layanan ?? '07.00 - 15.30 WIB' }}</p>
              </div>
            </div>
          </div>
        </div>
      </section>

    </main>

    <!-- ==================== MOBILE BOTTOM NAVIGATION CERAH ==================== -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 h-16 bg-white border-t border-slate-200/70 flex items-center justify-around px-2 z-30 shadow-sm">
      <button onclick="navigateTab('katalog')" id="mob-btn-katalog" class="flex flex-col items-center justify-center text-slate-400 hover:text-sky-600 gap-1 flex-1 py-1 font-semibold">
        <i data-lucide="book" class="w-5 h-5"></i>
        <span class="text-[11px]">Katalog</span>
      </button>
      <button onclick="navigateTab('anggota-dashboard')" id="mob-btn-anggota-dashboard" class="flex flex-col items-center justify-center text-slate-400 hover:text-sky-600 gap-1 flex-1 py-1 font-semibold">
        <i data-lucide="id-card" class="w-5 h-5"></i>
        <span class="text-[11px]">Profil</span>
      </button>
      <button onclick="navigateTab('sirkulasi')" id="mob-btn-sirkulasi" class="flex flex-col items-center justify-center text-sky-600 gap-1 flex-1 py-1 font-bold">
        <i data-lucide="arrow-left-right" class="w-5 h-5"></i>
        <span class="text-[11px]">Sirkulasi</span>
      </button>
      <button onclick="navigateTab('buku-hilang')" id="mob-btn-buku-hilang" class="flex flex-col items-center justify-center text-slate-400 hover:text-sky-600 gap-1 flex-1 py-1 font-semibold">
        <i data-lucide="alert-circle" class="w-5 h-5"></i>
        <span class="text-[11px]">Kasus</span>
      </button>
      <button onclick="navigateTab('pengaturan')" id="mob-btn-pengaturan" class="flex flex-col items-center justify-center text-slate-400 hover:text-sky-600 gap-1 flex-1 py-1 font-semibold">
        <i data-lucide="sliders-horizontal" class="w-5 h-5"></i>
        <span class="text-[11px]">Aturan</span>
      </button>
    </nav>
  </div>

  <!-- MODAL DETAIL PEMINJAMAN LENGKAP -->
  <div id="modal-detail-peminjaman" class="hidden fixed inset-0 z-50 bg-black/60  flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-2xl w-full p-6 shadow-sm relative max-h-[90vh] overflow-y-auto border border-slate-200/70 space-y-5">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <div class="flex items-center gap-2.5">
          <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center">
            <i data-lucide="clipboard-check" class="w-5 h-5"></i>
          </div>
          <div>
            <h3 class="font-extrabold text-base text-slate-900 leading-tight">Rincian Detail Transaksi Peminjaman</h3>
            <p class="text-xs text-slate-400 font-mono" id="modal-peminjaman-kode">-</p>
          </div>
        </div>
        <button onclick="closeModalDetailPeminjaman()" class="p-2 text-slate-400 hover:text-slate-700 rounded-full hover:bg-slate-100">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <!-- Info Peminjam & Petugas -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200/70">
        <div>
          <span class="text-slate-400 block text-[11px]">Nama Peminjam / Siswa:</span>
          <strong class="text-slate-900 font-bold text-sm" id="modal-peminjaman-nama">-</strong>
          <span class="text-slate-500 block text-[11px]" id="modal-peminjaman-kelas">-</span>
        </div>
        <div>
          <span class="text-slate-400 block text-[11px]">Nomor Identitas (NIS/NIP):</span>
          <span class="font-mono font-bold text-sky-700 text-xs" id="modal-peminjaman-nis">-</span>
          <span class="text-slate-400 block text-[11px] mt-1">Petugas Pelayan: <strong class="text-slate-700" id="modal-peminjaman-petugas">-</strong></span>
        </div>
        <div class="border-t border-slate-200/60 pt-2 sm:col-span-2 grid grid-cols-3 gap-2">
          <div>
            <span class="text-slate-400 block text-[11px]">Tgl Pinjam:</span>
            <strong class="text-slate-700 text-xs" id="modal-peminjaman-tgl-pinjam">-</strong>
          </div>
          <div>
            <span class="text-slate-400 block text-[11px]">Jatuh Tempo:</span>
            <strong class="text-slate-700 text-xs" id="modal-peminjaman-tgl-tempo">-</strong>
          </div>
          <div>
            <span class="text-slate-400 block text-[11px]">Status:</span>
            <span id="modal-peminjaman-status">-</span>
          </div>
        </div>
      </div>

      <!-- Daftar Buku -->
      <div>
        <h4 class="font-bold text-xs text-slate-800 uppercase tracking-wider mb-2.5 flex items-center gap-1.5">
          <i data-lucide="book-open" class="w-4 h-4 text-sky-600"></i>
          <span>Buku yang Dipinjam</span>
        </h4>
        <div class="border border-slate-200 rounded-xl overflow-hidden">
          <table class="w-full text-left text-xs">
            <thead class="bg-slate-100 text-slate-600 font-bold text-[11px] uppercase">
              <tr>
                <th class="py-2.5 px-3">Buku Koleksi</th>
                <th class="py-2.5 px-3">Barcode / Rak</th>
                <th class="py-2.5 px-3 text-center">Jumlah</th>
              </tr>
            </thead>
            <tbody id="modal-peminjaman-buku-list" class="divide-y divide-slate-100 text-slate-700">
              <!-- Diisi JavaScript -->
            </tbody>
          </table>
        </div>
      </div>

      <!-- Action Footer -->
      <div class="flex items-center justify-between pt-2 border-t border-slate-100">
        <span class="text-[11px] text-slate-400">SMKN 1 Metro • Sistem Perpustakaan</span>
        <button onclick="closeModalDetailPeminjaman()" class="px-5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
          Tutup Rincian
        </button>
      </div>
    </div>
  </div>

  <!-- MODAL DETAIL BUKU -->
  <div id="modal-detail-buku" class="hidden fixed inset-0 z-50 bg-black/60  flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-2xl w-full p-6 shadow-sm relative max-h-[90vh] overflow-y-auto border border-slate-200/70">
      <button onclick="closeModalDetailBuku()" class="absolute right-4 top-4 p-2 text-slate-400 hover:text-slate-700 rounded-full hover:bg-slate-100">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
      <div class="flex flex-col sm:flex-row gap-6">
        <div class="w-full sm:w-48 flex-shrink-0 flex flex-col items-center">
          <img id="detail-cover" src="" alt="Cover" class="w-40 sm:w-48 h-60 object-cover rounded-xl shadow-sm border border-slate-200" />
          <div id="detail-bos-badge" class="mt-3 w-full p-2 bg-amber-50 border border-amber-200 rounded-xl text-center">
            <span class="text-[11px] text-amber-800 font-black block flex items-center justify-center gap-1">
              <i data-lucide="award" class="w-3.5 h-3.5 text-amber-600"></i> <span id="detail-bos-sumber">DANA BOS</span>
            </span>
            <span id="detail-bos-periode" class="text-[11px] text-amber-700 font-bold block mt-0.5">T.A 2024 • Tahap 1</span>
          </div>
        </div>
        <div class="flex-1 space-y-4">
          <div>
            <span id="detail-kategori" class="px-3 py-1 rounded-full text-[11px] font-black bg-sky-100 text-sky-800 uppercase tracking-wide">Kategori</span>
            <h3 id="detail-judul" class="text-xl font-extrabold text-slate-900 mt-2 leading-snug">Judul Buku</h3>
            <p id="detail-penulis" class="text-xs text-sky-600 font-semibold">Penulis</p>
          </div>
          <div class="grid grid-cols-2 gap-3 text-xs border-y border-slate-100 py-3">
            <div><span class="text-slate-400 block text-[11px]">Kode Barcode</span><span id="detail-barcode" class="font-mono font-bold text-slate-800">BK-000123</span></div>
            <div><span class="text-slate-400 block text-[11px]">ISBN</span><span id="detail-isbn" class="font-semibold text-slate-800">978xxx</span></div>
            <div><span class="text-slate-400 block text-[11px]">Penerbit</span><span id="detail-penerbit" class="font-semibold text-slate-800">Penerbit</span></div>
            <div><span class="text-slate-400 block text-[11px]">Tahun</span><span id="detail-tahun" class="font-bold text-slate-800">2021</span></div>
            <div><span class="text-slate-400 block text-[11px]">Lokasi Rak</span><span id="detail-rak" class="font-bold text-amber-800 bg-amber-100 px-2 py-0.5 rounded inline-block">R-01-A</span></div>
            <div><span class="text-slate-400 block text-[11px]">Stok Tersedia</span><span id="detail-stok" class="font-bold text-sky-700">7 Eksemplar</span></div>
          </div>
          <div>
            <h4 class="text-xs font-bold text-slate-800 mb-1">Deskripsi / Sinopsis</h4>
            <p id="detail-deskripsi" class="text-xs text-slate-600 leading-relaxed"></p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL TAMBAH BUKU (Lengkap dengan Pengadaan Dana BOS) -->
  <div id="modal-tambah-buku" class="hidden fixed inset-0 z-50 bg-black/60  flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-xl w-full p-6 shadow-sm relative max-h-[90vh] overflow-y-auto space-y-4 border border-slate-200/70">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <div>
          <h3 class="font-bold text-sm text-slate-900">Tambah Buku Baru ke Database</h3>
          <p class="text-[11px] text-slate-400">Lengkapi data inventaris buku beserta informasi pengadaan dana BOS</p>
        </div>
        <button onclick="closeModalTambahBuku()" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-full">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form action="{{ route('perpus.buku.store') }}" method="POST" class="space-y-3.5 text-xs">
        @csrf
        <div>
          <label class="block font-bold mb-1 text-slate-700">Judul Buku *</label>
          <input type="text" name="judul_buku" required placeholder="Contoh: Praktikum Akuntansi Lembaga SMK" class="w-full px-3 py-2 border rounded-xl" />
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-bold mb-1 text-slate-700">Kode Barcode *</label>
            <input type="text" name="kode_barcode" required placeholder="BK-AKL002" class="w-full px-3 py-2 border rounded-xl font-mono" />
          </div>
          <div>
            <label class="block font-bold mb-1 text-slate-700">ISBN *</label>
            <input type="text" name="isbn" required placeholder="978-602-xxx-xxx" class="w-full px-3 py-2 border rounded-xl font-mono" />
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-bold mb-1 text-slate-700">Penulis *</label>
            <input type="text" name="penulis" required placeholder="Nama Penulis" class="w-full px-3 py-2 border rounded-xl" />
          </div>
          <div>
            <label class="block font-bold mb-1 text-slate-700">Penerbit *</label>
            <input type="text" name="penerbit" required placeholder="Nama Penerbit (Erlangga/Gramedia/dll)" class="w-full px-3 py-2 border rounded-xl" />
          </div>
        </div>
        <div class="grid grid-cols-3 gap-3">
          <div>
            <label class="block font-bold mb-1 text-slate-700">Tahun Terbit *</label>
            <input type="number" name="tahun_terbit" required value="2024" class="w-full px-3 py-2 border rounded-xl" />
          </div>
          <div>
            <label class="block font-bold mb-1 text-slate-700">Kategori / Jurusan *</label>
            <select name="kategori" class="w-full px-3 py-2 border rounded-xl bg-white font-medium">
              <option value="Akuntansi & Keuangan (AKL)">Akuntansi (AKL)</option>
              <option value="Bisnis Daring & Pemasaran (BDP)">Pemasaran (BDP)</option>
              <option value="Tata Kelola Perkantoran (OTKP)">Perkantoran (OTKP)</option>
              <option value="Perhotelan">Perhotelan</option>
              <option value="Tata Boga">Tata Boga</option>
              <option value="Usaha Perjalanan Wisata (UPW)">Pariwisata (UPW)</option>
              <option value="Novel & Sastra">Novel / Sastra</option>
              <option value="Umum & Self Improvement">Umum & Pengembangan Diri</option>
            </select>
          </div>
          <div>
            <label class="block font-bold mb-1 text-slate-700">Lokasi Rak *</label>
            <input type="text" name="lokasi_rak" required value="RAK-AKL-01" class="w-full px-3 py-2 border rounded-xl" />
          </div>
        </div>

        <!-- Box Khusus Informasi Pengadaan Dana BOS -->
        <div class="p-3.5 bg-amber-50 border border-amber-200 rounded-xl space-y-2.5">
          <div class="flex items-center gap-1.5 text-amber-900 font-extrabold text-[11px]">
            <i data-lucide="receipt" class="w-4 h-4 text-amber-600"></i>
            <span>Informasi Pengadaan & Sumber Dana BOS</span>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
            <div>
              <label class="block font-bold text-[11px] text-amber-800 mb-1">Sumber Pengadaan</label>
              <select name="sumber_dana" class="w-full px-2.5 py-1.5 border border-amber-200 rounded-lg bg-white text-[11px] font-medium">
                <option value="DANA BOS Reguler">DANA BOS Reguler</option>
                <option value="DANA BOS Kinerja">DANA BOS Kinerja</option>
                <option value="Hibah / Sumbangan Alumni">Hibah / Sumbangan</option>
                <option value="Anggaran Komite Sekolah">Komite Sekolah</option>
              </select>
            </div>
            <div>
              <label class="block font-bold text-[11px] text-amber-800 mb-1">Tahun Anggaran BOS</label>
              <select name="tahun_anggaran_bos" class="w-full px-2.5 py-1.5 border border-amber-200 rounded-lg bg-white text-[11px] font-medium">
                <option value="2025">T.A 2025</option>
                <option value="2024" selected>T.A 2024</option>
                <option value="2023">T.A 2023</option>
                <option value="2022">T.A 2022</option>
              </select>
            </div>
            <div>
              <label class="block font-bold text-[11px] text-amber-800 mb-1">Periode / Tahap Salur</label>
              <select name="periode_bos" class="w-full px-2.5 py-1.5 border border-amber-200 rounded-lg bg-white text-[11px] font-medium">
                <option value="Tahap 1 (Jan-Jun)" selected>Tahap 1 (Jan - Jun)</option>
                <option value="Tahap 2 (Jul-Des)">Tahap 2 (Jul - Des)</option>
                <option value="Tahap Khusus / Siplah">Belanja Siplah BOS</option>
              </select>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-bold mb-1 text-slate-700">Stok Total Eksemplar *</label>
            <input type="number" name="stok_total" required value="10" min="1" class="w-full px-3 py-2 border rounded-xl font-bold text-sky-700" />
          </div>
          <div>
            <label class="block font-bold mb-1 text-slate-700">URL Gambar Cover</label>
            <input type="url" name="cover_img" value="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400" class="w-full px-3 py-2 border rounded-xl" />
          </div>
        </div>
        <div>
          <label class="block font-bold mb-1 text-slate-700">Sinopsis / Ringkasan Buku</label>
          <textarea name="deskripsi" rows="2" class="w-full px-3 py-2 border rounded-xl" placeholder="Keterangan materi buku kejuruan atau sinopsis cerita novel..."></textarea>
        </div>
        <div class="pt-2 flex justify-end gap-2 border-t border-slate-100">
          <button type="button" onclick="closeModalTambahBuku()" class="px-4 py-2 border rounded-xl">Batal</button>
          <button type="submit" class="px-5 py-2 bg-gradient-to-r from-sky-600 to-sky-600 text-white rounded-xl font-bold shadow-sm">Simpan ke Database</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL TAMBAH ANGGOTA / SISWA OLEH PETUGAS -->
  <div id="modal-tambah-anggota" class="hidden fixed inset-0 z-50 bg-black/60  flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-sm relative max-h-[90vh] overflow-y-auto space-y-4 border border-sky-100">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
          </div>
          <div>
            <h3 class="font-bold text-sm text-slate-900">Daftarkan Siswa Baru</h3>
            <p class="text-[11px] text-slate-400">Akun siswa untuk akses sistem perpustakaan</p>
          </div>
        </div>
        <button onclick="closeModalTambahAnggota()" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-full">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form action="{{ route('perpus.anggota.store') }}" method="POST" class="space-y-3 text-xs">
        @csrf
        <div>
          <label class="block font-bold mb-1 text-slate-700">Nama Lengkap Siswa *</label>
          <input type="text" name="nama_lengkap" required placeholder="Contoh: Muhammad Rizky" class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-sky-500/30" />
          <p class="text-[11px] text-sky-700 font-medium mt-0.5">Otomatis menjadi <strong>Username</strong> login siswa</p>
        </div>
        <div>
          <label class="block font-bold mb-1 text-slate-700">NIS / NISN Siswa *</label>
          <input type="text" name="nis_nip" required placeholder="Contoh: 2201012350" class="w-full px-3 py-2 border rounded-xl font-mono focus:ring-2 focus:ring-sky-500/30" />
          <p class="text-[11px] text-sky-700 font-medium mt-0.5">Digunakan sebagai identitas siswa (NIS/NISN)</p>
        </div>
        <div>
          <label class="block font-bold mb-1 text-slate-700">Kelas / Jurusan *</label>
          <select name="kelas_jabatan" required class="w-full px-3 py-2 border rounded-xl bg-white font-medium focus:ring-2 focus:ring-sky-500/30">
            <option value="">-- Pilih Kelas Siswa --</option>
            <option value="X AKL 1">X AKL 1</option>
            <option value="X AKL 2">X AKL 2</option>
            <option value="XI AKL 1">XI AKL 1</option>
            <option value="XI AKL 2">XI AKL 2</option>
            <option value="XII AKL 1">XII AKL 1</option>
            <option value="XII AKL 2">XII AKL 2</option>
            <option value="X BDP 1">X BDP 1</option>
            <option value="XI BDP 1">XI BDP 1</option>
            <option value="XII BDP 1">XII BDP 1</option>
            <option value="X OTKP 1">X OTKP 1</option>
            <option value="XI OTKP 1">XI OTKP 1</option>
            <option value="XII OTKP 1">XII OTKP 1</option>
            <option value="X HTL 1">X HTL 1</option>
            <option value="XI HTL 1">XI HTL 1</option>
            <option value="XII HTL 1">XII HTL 1</option>
            <option value="X TBG 1">X TBG 1</option>
            <option value="XI TBG 1">XI TBG 1</option>
            <option value="XII TBG 1">XII TBG 1</option>
            <option value="X UPW 1">X UPW 1</option>
            <option value="XI UPW 1">XI UPW 1</option>
            <option value="XII UPW 1">XII UPW 1</option>
          </select>
        </div>
        <div>
          <label class="block font-bold mb-1 text-slate-700">Nomor WhatsApp / Kontak (Opsional)</label>
          <input type="text" name="nomor_kontak" placeholder="08xxxxxxxxxx" class="w-full px-3 py-2 border rounded-xl" />
        </div>
        <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
          <button type="button" onclick="closeModalTambahAnggota()" class="px-4 py-2 border rounded-xl hover:bg-slate-50 font-bold">Batal</button>
          <button type="submit" class="px-5 py-2 bg-sky-600 text-white rounded-xl font-bold shadow-sm hover:from-sky-600 hover:to-sky-700">Daftarkan Akun Siswa</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL TAMBAH PETUGAS -->
  <div id="modal-tambah-petugas" class="hidden fixed inset-0 z-50 bg-black/60  flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-sm relative max-h-[90vh] overflow-y-auto space-y-4 border border-slate-200/70">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h3 class="font-bold text-sm text-slate-900">Tambah Akun Petugas</h3>
        <button onclick="closeModalTambahPetugas()" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-full">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form action="{{ route('perpus.petugas.store') }}" method="POST" class="space-y-3 text-xs">
        @csrf
        <div>
          <label class="block font-bold mb-1">Nama Petugas *</label>
          <input type="text" name="nama_petugas" required placeholder="Siti Rahmawati" class="w-full px-3 py-2 border rounded-xl" />
        </div>
        <div>
          <label class="block font-bold mb-1">Username *</label>
          <input type="text" name="username" required placeholder="sitirahma" class="w-full px-3 py-2 border rounded-xl" />
        </div>
        <div>
          <label class="block font-bold mb-1">Password *</label>
          <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full px-3 py-2 border rounded-xl" />
        </div>
        <div>
          <label class="block font-bold mb-1">Role *</label>
          <select name="role" class="w-full px-3 py-2 border rounded-xl bg-white">
            <option value="petugas">Petugas</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
          <button type="button" onclick="closeModalTambahPetugas()" class="px-4 py-2 border rounded-xl">Batal</button>
          <button type="submit" class="px-5 py-2 bg-gradient-to-r from-sky-600 to-sky-600 text-white rounded-xl font-bold">Simpan Akun</button>
        </div>
      </form>
    </div>
  </div>

  <!-- JAVASCRIPT AJAX LIVE SEARCH & INTERAKTIVITAS -->
  <!-- MODAL EDIT SISWA -->
  <div id="modal-edit-siswa" class="hidden fixed inset-0 z-50 bg-black/60  flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-sm relative max-h-[90vh] overflow-y-auto space-y-4 border border-slate-200/70">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center">
            <i data-lucide="edit-3" class="w-4 h-4"></i>
          </div>
          <div>
            <h3 class="font-bold text-sm text-slate-900">Edit Data Siswa</h3>
            <p class="text-[11px] text-slate-400" id="edit-siswa-subtitle">Ubah informasi siswa</p>
          </div>
        </div>
        <button onclick="closeModalEditSiswa()" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-full">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form id="form-edit-siswa" method="POST" class="space-y-3 text-xs">
        @csrf
        @method('PUT')
        <div>
          <label class="block font-bold mb-1 text-slate-700">NIS / NISN (Tidak dapat diubah)</label>
          <input type="text" id="edit-siswa-nis" disabled class="w-full px-3 py-2 border rounded-xl bg-slate-100 font-mono text-slate-500" />
        </div>
        <div>
          <label class="block font-bold mb-1 text-slate-700">Nama Lengkap Siswa *</label>
          <input type="text" name="nama_lengkap" id="edit-siswa-nama" required class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-sky-500/30 font-medium" />
        </div>
        <div>
          <label class="block font-bold mb-1 text-slate-700">Kelas / Jurusan *</label>
          <select name="kelas_jabatan" id="edit-siswa-kelas" required class="w-full px-3 py-2 border rounded-xl bg-white font-medium focus:ring-2 focus:ring-sky-500/30">
            <option value="">-- Pilih Kelas Siswa --</option>
            <option value="X AKL 1">X AKL 1</option>
            <option value="X AKL 2">X AKL 2</option>
            <option value="XI AKL 1">XI AKL 1</option>
            <option value="XI AKL 2">XI AKL 2</option>
            <option value="XII AKL 1">XII AKL 1</option>
            <option value="XII AKL 2">XII AKL 2</option>
            <option value="X BDP 1">X BDP 1</option>
            <option value="XI BDP 1">XI BDP 1</option>
            <option value="XII BDP 1">XII BDP 1</option>
            <option value="X OTKP 1">X OTKP 1</option>
            <option value="XI OTKP 1">XI OTKP 1</option>
            <option value="XII OTKP 1">XII OTKP 1</option>
            <option value="X HTL 1">X HTL 1</option>
            <option value="XI HTL 1">XI HTL 1</option>
            <option value="XII HTL 1">XII HTL 1</option>
            <option value="X TBG 1">X TBG 1</option>
            <option value="XI TBG 1">XI TBG 1</option>
            <option value="XII TBG 1">XII TBG 1</option>
            <option value="X UPW 1">X UPW 1</option>
            <option value="XI UPW 1">XI UPW 1</option>
            <option value="XII UPW 1">XII UPW 1</option>
          </select>
        </div>
        <div>
          <label class="block font-bold mb-1 text-slate-700">Nomor WhatsApp / Kontak (Opsional)</label>
          <input type="text" name="nomor_kontak" id="edit-siswa-kontak" placeholder="08xxxxxxxxxx" class="w-full px-3 py-2 border rounded-xl" />
        </div>
        <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
          <button type="button" onclick="closeModalEditSiswa()" class="px-4 py-2 border rounded-xl hover:bg-slate-50 font-bold">Batal</button>
          <button type="submit" class="px-5 py-2 bg-gradient-to-r from-sky-600 to-sky-600 text-white rounded-xl font-bold shadow-sm hover:from-sky-700 hover:to-sky-700">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL EDIT PETUGAS -->
  <div id="modal-edit-petugas" class="hidden fixed inset-0 z-50 bg-black/60  flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-sm relative max-h-[90vh] overflow-y-auto space-y-4 border border-slate-200/70">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center">
            <i data-lucide="shield" class="w-4 h-4"></i>
          </div>
          <div>
            <h3 class="font-bold text-sm text-slate-900">Edit Akun Petugas</h3>
            <p class="text-[11px] text-slate-400">Perbarui data atau password petugas</p>
          </div>
        </div>
        <button onclick="closeModalEditPetugas()" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-full">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form id="form-edit-petugas" method="POST" class="space-y-3 text-xs">
        @csrf
        @method('PUT')
        <div>
          <label class="block font-bold mb-1">Nama Petugas *</label>
          <input type="text" name="nama_petugas" id="edit-petugas-nama" required class="w-full px-3 py-2 border rounded-xl font-medium" />
        </div>
        <div>
          <label class="block font-bold mb-1">Username *</label>
          <input type="text" name="username" id="edit-petugas-username" required class="w-full px-3 py-2 border rounded-xl font-mono" />
        </div>
        <div>
          <label class="block font-bold mb-1">Password Baru (Kosongkan jika tidak diubah)</label>
          <input type="password" name="password" placeholder="Minimal 6 karakter" class="w-full px-3 py-2 border rounded-xl" />
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-bold mb-1">Role *</label>
            <select name="role" id="edit-petugas-role" class="w-full px-3 py-2 border rounded-xl bg-white font-medium">
              <option value="petugas">Petugas</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <div>
            <label class="block font-bold mb-1">Status Akses *</label>
            <select name="status_aktif" id="edit-petugas-status" class="w-full px-3 py-2 border rounded-xl bg-white font-medium">
              <option value="Aktif">Aktif</option>
              <option value="Nonaktif">Nonaktif</option>
            </select>
          </div>
        </div>
        <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
          <button type="button" onclick="closeModalEditPetugas()" class="px-4 py-2 border rounded-xl">Batal</button>
          <button type="submit" class="px-5 py-2 bg-gradient-to-r from-sky-600 to-sky-600 text-white rounded-xl font-bold">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
  <script>
    let ajaxSearchTimeout = null;

    document.addEventListener('DOMContentLoaded', () => {
      lucide.createIcons();
      initBarcode();
      updateSidebarClock();
      setInterval(updateSidebarClock, 1000);
    });

    function updateSidebarClock() {
      const now = new Date();
      const hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][now.getDay()];
      const bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][now.getMonth()];
      const tgl = `${hari}, ${now.getDate()} ${bulan} ${now.getFullYear()}`;
      const jam = String(now.getHours()).padStart(2, '0');
      const mnt = String(now.getMinutes()).padStart(2, '0');

      const dateEl = document.getElementById('sidebar-date');
      const timeEl = document.getElementById('sidebar-time');
      if (dateEl) dateEl.innerText = tgl;
      if (timeEl) timeEl.innerText = `${jam}:${mnt} WIB`;
    }

    // Toggle & Singkirkan Sidebar
    let sidebarVisible = true;
    function toggleSidebar() {
      const sidebar = document.getElementById('desktop-sidebar');
      if (!sidebar) return;

      if (sidebarVisible) {
        // Singkirkan Sidebar (Sembunyikan)
        sidebar.classList.add('!-ml-64', '!opacity-0', '!pointer-events-none');
        sidebarVisible = false;
      } else {
        // Tampilkan Kembali Sidebar
        sidebar.classList.remove('!-ml-64', '!opacity-0', '!pointer-events-none');
        sidebarVisible = true;
      }
      lucide.createIcons();
    }

    function initBarcode() {
      try {
        JsBarcode("#member-barcode", "1234567890", {
          format: "CODE128",
          lineColor: "#064e3b",
          width: 1.5,
          height: 35,
          displayValue: true,
          fontSize: 10,
          margin: 2
        });
      } catch (e) {}
    }

    // ==========================================
    // PENCARIAN LIVE DENGAN AJAX KE SERVER
    // ==========================================

    function onKatalogSearchInput() {
      clearTimeout(ajaxSearchTimeout);
      document.getElementById('search-spinner').classList.remove('hidden');
      ajaxSearchTimeout = setTimeout(() => {
        triggerSearchAjax();
      }, 300); // Debounce 300ms agar efisien
    }

    function triggerSearchAjax() {
      const q = document.getElementById('katalog-search-ajax').value;
      const kategori = document.getElementById('katalog-kategori-ajax').value;
      const status = document.getElementById('katalog-status-ajax').value;
      const rak = document.getElementById('katalog-rak-ajax').value;
      const spinner = document.getElementById('search-spinner');

      spinner.classList.remove('hidden');

      const params = new URLSearchParams({
        q: q,
        kategori: kategori,
        status: status,
        rak: rak
      });

      fetch(`/perpus/buku/search-ajax?${params.toString()}`, {
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        }
      })
      .then(response => response.json())
      .then(res => {
        spinner.classList.add('hidden');
        if (res.status === 'success') {
          renderAjaxKatalogResults(res.data);
          document.getElementById('ajax-result-status').innerText = `Menemukan ${res.count} koleksi buku`;
        }
      })
      .catch(err => {
        spinner.classList.add('hidden');
        console.error('AJAX Search error:', err);
      });
    }

    function renderAjaxKatalogResults(data) {
      const tbody = document.getElementById('katalog-ajax-tbody');
      const cards = document.getElementById('katalog-ajax-cards');

      if (!data || data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="10" class="py-8 text-center text-slate-400 font-medium">Buku tidak ditemukan untuk kriteria pencarian tersebut.</td></tr>`;
        cards.innerHTML = `<div class="p-6 text-center text-slate-400 text-xs col-span-full">Tidak ada buku ditemukan.</div>`;
        return;
      }

      // Render Desktop Table
      tbody.innerHTML = data.map(b => {
        const cover = b.cover_img || 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400';
        const isTersedia = b.stok_tersedia > 0;
        const statusBadge = isTersedia 
          ? `<span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800 border border-sky-300">Tersedia</span>`
          : `<span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-300">Habis</span>`;

        const bJson = JSON.stringify(b).replace(/"/g, '&quot;');

        return `
          <tr class="hover:bg-sky-50/50 transition-colors">
            <td class="py-3 px-4">
              <div class="flex items-center gap-3">
                <img src="${cover}" alt="${b.judul_buku}" class="w-10 h-14 object-cover rounded-lg shadow border border-slate-200 flex-shrink-0">
                <div>
                  <h4 class="font-bold text-slate-900 leading-snug line-clamp-1 hover:text-sky-600 transition-colors">${b.judul_buku}</h4>
                  <p class="text-[11px] text-slate-400">${b.penerbit} (${b.tahun_terbit})</p>
                </div>
              </div>
            </td>
            <td class="py-3 px-3 font-mono font-bold text-sky-700 bg-sky-50/50 rounded">${b.kode_barcode}</td>
            <td class="py-3 px-3 font-mono text-slate-500 whitespace-nowrap">${b.isbn}</td>
            <td class="py-3 px-3">
              <p class="font-semibold text-slate-800">${b.penulis}</p>
              <p class="text-[11px] text-slate-400">${b.penerbit}</p>
            </td>
            <td class="py-3 px-2 text-center font-bold text-slate-700">${b.tahun_terbit}</td>
            <td class="py-3 px-2 text-center">
              <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800">${b.kategori}</span>
            </td>
            <td class="py-3 px-2 text-center">
              <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold whitespace-nowrap bg-amber-50 text-amber-700 border border-amber-200">${b.lokasi_rak}</span>
            </td>
            <td class="py-3 px-2 text-center font-bold text-slate-800">
              <span class="text-sky-700">${b.stok_tersedia}</span> / <span>${b.stok_total}</span>
            </td>
            <td class="py-3 px-3 text-center">${statusBadge}</td>
            <td class="py-3 px-3 text-center">
              <button onclick="showDetailBukuModal(${bJson})" class="px-3 py-1.5 bg-sky-50 text-sky-700 hover:bg-sky-600 hover:text-white rounded-lg font-bold transition-all shadow-sm">
                Detail
              </button>
            </td>
          </tr>
        `;
      }).join('');

      // Render Mobile Cards
      cards.innerHTML = data.map(b => {
        const cover = b.cover_img || 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400';
        const bJson = JSON.stringify(b).replace(/"/g, '&quot;');
        return `
          <div onclick="showDetailBukuModal(${bJson})" class="bg-white p-3.5 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] flex items-center justify-between gap-3 active:scale-[0.99] transition-transform cursor-pointer hover:border-sky-300">
            <div class="flex items-center gap-3">
              <img src="${cover}" alt="${b.judul_buku}" class="w-12 h-16 object-cover rounded-xl shadow border border-slate-100 flex-shrink-0">
              <div class="space-y-1">
                <h4 class="font-bold text-xs text-slate-900 leading-tight line-clamp-1">${b.judul_buku}</h4>
                <p class="text-[11px] text-slate-400 font-medium">${b.penulis}</p>
                <div class="flex items-center gap-2 text-[11px]">
                  <span class="px-2 py-0.5 bg-amber-100 text-amber-800 font-bold rounded">${b.lokasi_rak}</span>
                  <span class="text-slate-600 font-semibold">Stok: <strong class="text-sky-700">${b.stok_tersedia}/${b.stok_total}</strong></span>
                </div>
              </div>
            </div>
            <div class="text-sky-500">
              <i data-lucide="chevron-right" class="w-5 h-5"></i>
            </div>
          </div>
        `;
      }).join('');

      lucide.createIcons();
    }

    function quickFilterCategoryAjax(cat) {
      document.getElementById('katalog-kategori-ajax').value = cat;
      document.querySelectorAll('.cat-pill-ajax').forEach(pill => {
        if (pill.innerText === (cat || 'Semua')) {
          pill.className = 'cat-pill-ajax px-3 py-1.5 text-xs rounded-full bg-sky-600 text-white font-bold whitespace-nowrap shadow-sm';
        } else {
          pill.className = 'cat-pill-ajax px-3 py-1.5 text-xs rounded-full bg-sky-50 text-sky-700 hover:bg-sky-100 font-bold whitespace-nowrap';
        }
      });
      triggerSearchAjax();
    }

    function resetKatalogAjax() {
      document.getElementById('katalog-search-ajax').value = '';
      document.getElementById('katalog-kategori-ajax').value = '';
      document.getElementById('katalog-status-ajax').value = '';
      document.getElementById('katalog-rak-ajax').value = '';
      quickFilterCategoryAjax('');
    }

    // Role Switcher
    function setRole(role) {
      const btnPetugas = document.getElementById('role-btn-petugas');
      const btnSiswa = document.getElementById('role-btn-siswa');
      const headerUser = document.getElementById('header-username');
      const headerRole = document.getElementById('header-role-text');
      const headerAvatar = document.getElementById('header-avatar');

      if (role === 'petugas') {
        btnPetugas.className = 'px-3 py-1.5 rounded-lg font-bold text-white bg-gradient-to-r from-sky-600 to-sky-600 shadow transition-all flex items-center gap-1.5';
        btnSiswa.className = 'px-3 py-1.5 rounded-lg font-bold text-slate-600 hover:text-sky-600 transition-all flex items-center gap-1.5';
        headerUser.innerText = 'Petugas Perpustakaan';
        headerRole.innerText = 'Petugas Perpustakaan';
        headerAvatar.src = 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100';

        // Tampilkan seluruh menu manajemen untuk petugas
        document.getElementById('nav-btn-sirkulasi')?.classList.remove('hidden');
        document.getElementById('nav-btn-detail-peminjaman')?.classList.remove('hidden');
        document.getElementById('nav-btn-buku-hilang')?.classList.remove('hidden');
        document.getElementById('nav-btn-petugas')?.classList.remove('hidden');
        document.getElementById('nav-btn-pengaturan')?.classList.remove('hidden');
        navigateTab('katalog');
      } else {
        btnSiswa.className = 'px-3 py-1.5 rounded-lg font-bold text-white bg-gradient-to-r from-sky-600 to-sky-600 shadow transition-all flex items-center gap-1.5';
        btnPetugas.className = 'px-3 py-1.5 rounded-lg font-bold text-slate-600 hover:text-sky-600 transition-all flex items-center gap-1.5';
        headerUser.innerText = '{{ session('user_name', 'Budi Santoso') }}';
        headerRole.innerText = 'Siswa (SMKN 1 Metro)';
        headerAvatar.src = 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100';

        // Untuk Siswa: Sederhanakan navigasi, sembunyikan menu manajemen perpustakaan
        document.getElementById('nav-btn-sirkulasi')?.classList.add('hidden');
        document.getElementById('nav-btn-detail-peminjaman')?.classList.add('hidden');
        document.getElementById('nav-btn-buku-hilang')?.classList.add('hidden');
        document.getElementById('nav-btn-petugas')?.classList.add('hidden');
        document.getElementById('nav-btn-pengaturan')?.classList.add('hidden');
        navigateTab('katalog');
      }
    }

    // Tab Navigation
    function navigateTab(tabId) {
      document.querySelectorAll('.tab-page').forEach(el => el.classList.add('hidden'));
      const target = document.getElementById(`tab-${tabId}`);
      if (target) target.classList.remove('hidden');

      const mapTitle = {
        'katalog': 'Katalog Buku',
        'anggota-dashboard': 'Dashboard Anggota',
        'sirkulasi': 'Transaksi & Riwayat Peminjaman',
        'buku-hilang': 'Buku Hilang / Rusak',
        'petugas': 'Kelola Siswa & Petugas',
        'pengaturan': 'Pengaturan Sistem'
      };
      document.getElementById('breadcrumb-current').innerText = mapTitle[tabId] || 'Sistem Perpustakaan';

      const keys = ['katalog', 'anggota-dashboard', 'sirkulasi', 'buku-hilang', 'petugas', 'pengaturan'];
      keys.forEach(k => {
        const dBtn = document.getElementById(`nav-btn-${k}`);
        if (dBtn) {
          if (k === tabId) {
            dBtn.className = 'w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition-all bg-sky-50 text-sky-700 ring-1 ring-sky-100';
          } else {
            dBtn.className = 'w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all text-slate-600 hover:bg-slate-100 hover:text-slate-900';
          }
        }
        const mBtn = document.getElementById(`mob-btn-${k}`);
        if (mBtn) {
          if (k === tabId) {
            mBtn.className = 'flex flex-col items-center justify-center text-sky-600 gap-1 flex-1 py-1 font-bold';
          } else {
            mBtn.className = 'flex flex-col items-center justify-center text-slate-400 hover:text-sky-600 gap-1 flex-1 py-1 font-semibold';
          }
        }
      });

      lucide.createIcons();
    }

    // Modal Details
    function showDetailBukuModal(buku) {
      document.getElementById('detail-cover').src = buku.cover_img || 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400';
      document.getElementById('detail-judul').innerText = buku.judul_buku;
      document.getElementById('detail-penulis').innerText = `Penulis: ${buku.penulis}`;
      document.getElementById('detail-kategori').innerText = buku.kategori;
      document.getElementById('detail-barcode').innerText = buku.kode_barcode;
      document.getElementById('detail-isbn').innerText = buku.isbn;
      document.getElementById('detail-penerbit').innerText = buku.penerbit;
      document.getElementById('detail-tahun').innerText = buku.tahun_terbit;
      document.getElementById('detail-rak').innerText = buku.lokasi_rak;
      document.getElementById('detail-stok').innerText = `${buku.stok_tersedia} / ${buku.stok_total} Eksemplar`;
      document.getElementById('detail-deskripsi').innerText = buku.deskripsi || 'Tidak ada sinopsis.';

      // Informasi Pengadaan Dana BOS
      const sumber = buku.sumber_dana || 'DANA BOS Reguler';
      const thn = buku.tahun_anggaran_bos || '2024';
      const periode = buku.periode_bos || 'Tahap 1';
      document.getElementById('detail-bos-sumber').innerText = sumber;
      document.getElementById('detail-bos-periode').innerText = `T.A ${thn} • ${periode}`;

      document.getElementById('modal-detail-buku').classList.remove('hidden');
      lucide.createIcons();
    }

    function closeModalDetailBuku() { document.getElementById('modal-detail-buku').classList.add('hidden'); }
    function openModalTambahBuku() { document.getElementById('modal-tambah-buku').classList.remove('hidden'); }
    function closeModalTambahBuku() { document.getElementById('modal-tambah-buku').classList.add('hidden'); }
    function openModalTambahPetugas() { document.getElementById('modal-tambah-petugas').classList.remove('hidden'); }
    function closeModalTambahPetugas() { document.getElementById('modal-tambah-petugas').classList.add('hidden'); }
    function openModalTambahAnggota() { document.getElementById('modal-tambah-anggota').classList.remove('hidden'); }
    function closeModalTambahAnggota() { document.getElementById('modal-tambah-anggota').classList.add('hidden'); }

    // Modal & Filter Detail Peminjaman
    function bukaModalDetailPeminjaman(trx) {
      document.getElementById('modal-peminjaman-kode').innerText = trx.kode_transaksi;
      document.getElementById('modal-peminjaman-nama').innerText = trx.anggota ? trx.anggota.nama_lengkap : 'Umum';
      document.getElementById('modal-peminjaman-kelas').innerText = trx.anggota ? (trx.anggota.kelas_jabatan || '-') : '-';
      document.getElementById('modal-peminjaman-nis').innerText = trx.nis_nip;
      document.getElementById('modal-peminjaman-petugas').innerText = trx.petugas ? trx.petugas.nama_petugas : 'Admin';
      document.getElementById('modal-peminjaman-tgl-pinjam').innerText = trx.tanggal_pinjam;
      document.getElementById('modal-peminjaman-tgl-tempo').innerText = trx.tanggal_jatuh_tempo;

      const statusEl = document.getElementById('modal-peminjaman-status');
      if (trx.status === 'dipinjam') {
        statusEl.innerHTML = '<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-300">Dipinjam</span>';
      } else if (trx.status === 'dikembalikan') {
        statusEl.innerHTML = '<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800 border border-sky-300">Dikembalikan</span>';
      } else {
        statusEl.innerHTML = '<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-300">Terlambat</span>';
      }

      // Render items
      const tbody = document.getElementById('modal-peminjaman-buku-list');
      if (trx.detail_transaksi && trx.detail_transaksi.length > 0) {
        tbody.innerHTML = trx.detail_transaksi.map(dt => {
          const b = dt.buku || {};
          const cover = b.cover_img || 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=100';
          return `
            <tr class="hover:bg-slate-50">
              <td class="py-2.5 px-3">
                <div class="flex items-center gap-2">
                  <img src="${cover}" class="w-8 h-10 object-cover rounded shadow-sm border border-slate-200">
                  <div>
                    <h5 class="font-bold text-slate-800 text-xs">${b.judul_buku || 'Judul Buku'}</h5>
                    <p class="text-[11px] text-slate-400">${b.penulis || '-'} • ${b.kategori || '-'}</p>
                  </div>
                </div>
              </td>
              <td class="py-2.5 px-3 font-mono text-[11px] text-slate-600">
                <span class="font-bold text-sky-700">${b.kode_barcode || '-'}</span>
                <span class="block text-[11px] text-amber-700 font-sans font-bold">${b.lokasi_rak || '-'}</span>
              </td>
              <td class="py-2.5 px-3 text-center font-bold text-sky-700">
                <span class="bg-sky-100 text-sky-800 px-2 py-0.5 rounded-full text-xs">${dt.jumlah || 1}</span>
              </td>
            </tr>
          `;
        }).join('');
      } else {
        tbody.innerHTML = '<tr><td colspan="3" class="py-4 text-center text-slate-400 italic">Tidak ada rincian item buku</td></tr>';
      }

      document.getElementById('modal-detail-peminjaman').classList.remove('hidden');
      lucide.createIcons();
    }

    function closeModalDetailPeminjaman() {
      document.getElementById('modal-detail-peminjaman').classList.add('hidden');
    }

    // Filter live search di tabel peminjaman
    function filterTabelPeminjaman() {
      const q = (document.getElementById('search-peminjaman').value || '').toLowerCase();
      const status = document.getElementById('filter-status-peminjaman').value;
      const rows = document.querySelectorAll('.row-peminjaman-item');
      let visibleCount = 0;

      rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        const text = row.innerText.toLowerCase();
        const matchText = text.includes(q);
        const matchStatus = !status || rowStatus === status;

        if (matchText && matchStatus) {
          row.style.display = '';
          visibleCount++;
        } else {
          row.style.display = 'none';
        }
      });

      document.getElementById('total-count-pinjam').innerText = visibleCount;
    }
    // State Pagination Siswa
    let currentPageSiswa = 1;
    let perPageSiswa = 10;

    function changePerPageSiswa() {
      const val = document.getElementById('per-page-siswa').value;
      perPageSiswa = val === 'all' ? 999999 : parseInt(val);
      currentPageSiswa = 1;
      filterSiswaTable();
    }

    function filterSiswaTable() {
      const q = (document.getElementById('search-siswa')?.value || '').toLowerCase().trim();
      const kelasFilter = (document.getElementById('filter-kelas-siswa')?.value || '').toLowerCase().trim();
      const rows = Array.from(document.querySelectorAll('.row-siswa'));
      
      // Filter data sesuai kata kunci & kelas
      const matchedRows = rows.filter(r => {
        const nama = (r.getAttribute('data-nama') || '').toLowerCase();
        const nis = (r.getAttribute('data-nis') || '').toLowerCase();
        const kelas = (r.getAttribute('data-kelas') || '').toLowerCase();
        
        const matchQ = !q || nama.includes(q) || nis.includes(q) || kelas.includes(q);
        const matchKelas = !kelasFilter || kelas.includes(kelasFilter);
        return matchQ && matchKelas;
      });

      const totalMatched = matchedRows.length;
      const countEl = document.getElementById('count-siswa');
      if (countEl) countEl.innerText = totalMatched;

      // Hitung total halaman
      const totalPages = Math.max(1, Math.ceil(totalMatched / perPageSiswa));
      if (currentPageSiswa > totalPages) currentPageSiswa = totalPages;
      if (currentPageSiswa < 1) currentPageSiswa = 1;

      const startIndex = (currentPageSiswa - 1) * perPageSiswa;
      const endIndex = startIndex + perPageSiswa;

      // Sembunyikan semua dulu
      rows.forEach(r => r.style.display = 'none');

      // Tampilkan baris pada halaman aktif
      matchedRows.slice(startIndex, endIndex).forEach(r => {
        r.style.display = '';
      });

      // Update info teks pagination
      const infoEl = document.getElementById('info-pagination-siswa');
      if (infoEl) {
        if (totalMatched === 0) {
          infoEl.innerHTML = '<span class="text-rose-500 font-semibold">Tidak ada data siswa ditemukan</span>';
        } else {
          const from = startIndex + 1;
          const to = Math.min(endIndex, totalMatched);
          infoEl.innerHTML = `Menampilkan <strong class="text-slate-800">${from} - ${to}</strong> dari <strong class="text-sky-700">${totalMatched}</strong> siswa`;
        }
      }

      // Render tombol pagination
      renderPaginationControls(totalPages, totalMatched);
      lucide.createIcons();
    }

    function goToPageSiswa(page) {
      currentPageSiswa = page;
      filterSiswaTable();
    }

    function renderPaginationControls(totalPages, totalMatched) {
      const controls = document.getElementById('pagination-controls-siswa');
      if (!controls) return;

      if (totalPages <= 1 || totalMatched === 0) {
        controls.innerHTML = '';
        return;
      }

      let html = '';
      
      // Tombol Prev
      const prevDisabled = currentPageSiswa <= 1 ? 'disabled class="opacity-40 cursor-not-allowed px-2.5 py-1 text-slate-400 bg-white border border-slate-200 rounded-lg text-xs"' : `onclick="goToPageSiswa(${currentPageSiswa - 1})" class="px-2.5 py-1 text-slate-700 bg-white hover:bg-slate-100 border border-slate-200 rounded-lg text-xs font-bold transition"`;
      html += `<button type="button" ${prevDisabled} title="Halaman Sebelumnya">&laquo; Prev</button>`;

      // Nomor halaman
      for (let i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || (i >= currentPageSiswa - 1 && i <= currentPageSiswa + 1)) {
          if (i === currentPageSiswa) {
            html += `<button type="button" class="w-7 h-7 bg-sky-600 text-white rounded-lg text-xs font-black shadow-sm">${i}</button>`;
          } else {
            html += `<button type="button" onclick="goToPageSiswa(${i})" class="w-7 h-7 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-lg text-xs font-bold transition">${i}</button>`;
          }
        } else if (i === currentPageSiswa - 2 || i === currentPageSiswa + 2) {
          html += `<span class="px-1 text-slate-400 text-xs">...</span>`;
        }
      }

      // Tombol Next
      const nextDisabled = currentPageSiswa >= totalPages ? 'disabled class="opacity-40 cursor-not-allowed px-2.5 py-1 text-slate-400 bg-white border border-slate-200 rounded-lg text-xs"' : `onclick="goToPageSiswa(${currentPageSiswa + 1})" class="px-2.5 py-1 text-slate-700 bg-white hover:bg-slate-100 border border-slate-200 rounded-lg text-xs font-bold transition"`;
      html += `<button type="button" ${nextDisabled} title="Halaman Selanjutnya">Next &raquo;</button>`;

      controls.innerHTML = html;
    }

    // Panggil filter saat DOM siap
    document.addEventListener('DOMContentLoaded', () => {
      filterSiswaTable();
    });

    function openEditSiswa(siswa) {
      document.getElementById('edit-siswa-nis').value = siswa.nis_nip;
      document.getElementById('edit-siswa-nama').value = siswa.nama_lengkap;
      document.getElementById('edit-siswa-kelas').value = siswa.kelas_jabatan || '';
      document.getElementById('edit-siswa-kontak').value = siswa.nomor_kontak || '';
      document.getElementById('edit-siswa-subtitle').innerText = 'NIS: ' + siswa.nis_nip;
      document.getElementById('form-edit-siswa').action = '/perpus/anggota/' + encodeURIComponent(siswa.nis_nip);
      document.getElementById('modal-edit-siswa').classList.remove('hidden');
      lucide.createIcons();
    }

    function closeModalEditSiswa() {
      document.getElementById('modal-edit-siswa').classList.add('hidden');
    }

    function openEditPetugas(petugas) {
      document.getElementById('edit-petugas-nama').value = petugas.nama_petugas;
      document.getElementById('edit-petugas-username').value = petugas.username;
      document.getElementById('edit-petugas-role').value = petugas.role;
      document.getElementById('edit-petugas-status').value = petugas.status_aktif || 'Aktif';
      document.getElementById('form-edit-petugas').action = '/perpus/petugas/' + petugas.id_petugas;
      document.getElementById('modal-edit-petugas').classList.remove('hidden');
      lucide.createIcons();
    }

    function closeModalEditPetugas() {
      document.getElementById('modal-edit-petugas').classList.add('hidden');
    }
  </script>
</body>
</html>








