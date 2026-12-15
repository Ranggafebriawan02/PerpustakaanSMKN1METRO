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
          <button type="button" onclick="toggleKatalogDropdown()" id="nav-btn-katalog" aria-expanded="false" aria-controls="sidebar-katalog-submenu" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all text-slate-600 hover:bg-slate-100 hover:text-slate-900">
            <i data-lucide="book" class="w-[18px] h-[18px]" aria-hidden="true"></i>
            <span class="flex-1 text-left">Katalog Buku</span>
            <i data-lucide="chevron-down" id="sidebar-katalog-chevron" class="w-4 h-4 transition-transform" aria-hidden="true"></i>
          </button>
          <div id="sidebar-katalog-submenu" class="hidden ml-5 pl-3 border-l border-slate-200 space-y-0.5">
            @foreach([
              ['', 'Semua Koleksi', $bukuList->count()],
              ['2024', 'BOS 2024', $bukuList->where('tahun_anggaran_bos', '2024')->count()],
              ['2025', 'BOS 2025', $bukuList->where('tahun_anggaran_bos', '2025')->count()],
              ['2026', 'BOS 2026', $bukuList->where('tahun_anggaran_bos', '2026')->count()],
            ] as [$thnVal, $thnLabel, $jml])
              <button type="button" data-sidebar-bos="{{ $thnVal }}" onclick="pilihTahunBosDariSidebar('{{ $thnVal }}')"
                class="sidebar-bos-btn w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:bg-sky-50 hover:text-sky-700 transition-colors">
                <span>{{ $thnLabel }}</span>
                <span class="text-[11px] font-bold tabular-nums text-slate-500">{{ $jml }}</span>
              </button>
            @endforeach
          </div>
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
        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2">Absensi Kunjungan</p>
        <div class="space-y-1">
          <button onclick="navigateTab('kunjungan')" id="nav-btn-kunjungan" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all text-slate-600 hover:bg-slate-100 hover:text-slate-900">
            <i data-lucide="users" class="w-[18px] h-[18px]"></i>
            <span>Data Kunjungan</span>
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

