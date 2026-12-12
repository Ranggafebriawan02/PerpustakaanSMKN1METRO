    
    <!-- Top Header Bar -->
    <header class="h-16 bg-white border-b border-slate-200 px-4 md:px-8 flex items-center justify-between flex-shrink-0 z-10">
      <div class="flex items-center gap-3 min-w-0">
        <!-- Tombol Buka / Singkirkan Sidebar (khusus desktop, di mobile pakai bottom nav) -->
        <button onclick="toggleSidebar()" id="sidebar-toggle-btn" title="Toggle Sidebar" class="hidden md:flex min-h-[44px] min-w-[44px] p-2 text-sky-700 bg-sky-50 hover:bg-sky-100 hover:text-sky-800 rounded-xl transition-colors items-center justify-center">
          <i data-lucide="panel-left" class="w-5 h-5" aria-hidden="true"></i>
        </button>

        <div class="md:hidden flex items-center gap-2.5 min-w-0">
          <div class="w-9 h-9 rounded-xl bg-sky-700 text-white flex items-center justify-center font-extrabold text-xs flex-shrink-0">
            SMK
          </div>
          <div class="min-w-0">
            <span class="font-bold text-sm text-slate-900 block leading-tight truncate">Perpus SMKN 1 Metro</span>
            <span class="text-xs text-sky-700 font-semibold block leading-tight truncate">Portal Petugas</span>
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
      <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
        <!-- TOMBOL PURE PEMINJAMAN JAM PELAJARAN (MENCOLOK & PRAKTIS) -->
        <a href="{{ route('pinjam.cepat') }}" title="Buka Form Khusus Pinjam Jam Pelajaran" class="min-h-[44px] px-3 sm:px-4 bg-sky-700 hover:bg-sky-800 text-white rounded-xl text-xs sm:text-sm font-bold transition-colors flex items-center gap-1.5 sm:gap-2">
          <i data-lucide="book-open-check" class="w-4 h-4" aria-hidden="true"></i>
          <span class="hidden sm:inline">Pinjam Jam Pelajaran</span><span class="sm:hidden">Pinjam</span>
        </a>

        <!-- Indikator Halaman Petugas -->
        <div class="hidden lg:flex items-center gap-1.5 bg-slate-100 text-slate-700 px-3 py-1.5 rounded-xl text-xs font-semibold">
          <i data-lucide="shield" class="w-4 h-4 text-sky-700" aria-hidden="true"></i>
          <span>Mode: Petugas Perpustakaan</span>
        </div>

        <!-- User Info Avatar & Menu Login / Logout -->
        @if(session()->has('user_id'))
        <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
          <img id="header-avatar" width="36" height="36" src="{{ session('user_avatar', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100') }}" class="w-9 h-9 rounded-full object-cover border border-slate-200" alt="Avatar">
          <div class="hidden sm:block text-left text-xs leading-tight">
            <p id="header-username" class="font-bold text-slate-900">{{ session('user_name', 'User') }}</p>
            <p id="header-role-text" class="text-[11px] text-sky-700 font-semibold uppercase">{{ session('user_role', 'Petugas') }}</p>
          </div>
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" aria-label="Keluar" title="Keluar / Logout" class="min-w-[44px] min-h-[44px] flex items-center justify-center text-rose-700 hover:bg-rose-50 rounded-xl transition-colors">
              <i data-lucide="log-out" class="w-4 h-4" aria-hidden="true"></i>
            </button>
          </form>
        </div>
        @else
        <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
          <a href="{{ route('login') }}" class="min-h-[44px] px-3.5 bg-sky-700 hover:bg-sky-800 text-white rounded-xl text-xs font-bold flex items-center gap-1.5 transition-colors">
            <i data-lucide="log-in" class="w-4 h-4" aria-hidden="true"></i>
            <span>Masuk / Login</span>
          </a>
        </div>
        @endif
      </div>
    </header>

    <!-- Alert Success Flash Message -->
    @if(session('success'))
    <div class="m-4 mb-0 p-3 bg-sky-50 border border-sky-200 text-sky-900 text-sm font-semibold rounded-xl flex items-center justify-between gap-2">
      <div class="flex items-center gap-2.5 min-w-0">
        <div class="w-6 h-6 rounded-full bg-sky-700 text-white flex items-center justify-center flex-shrink-0">
          <i data-lucide="check" class="w-4 h-4" aria-hidden="true"></i>
        </div>
        <span>{{ session('success') }}</span>
      </div>
      <button onclick="this.parentElement.remove()" aria-label="Tutup pesan" class="min-w-[44px] min-h-[44px] flex items-center justify-center text-sky-700 hover:text-sky-900 font-bold text-lg">&times;</button>
    </div>
    @endif

