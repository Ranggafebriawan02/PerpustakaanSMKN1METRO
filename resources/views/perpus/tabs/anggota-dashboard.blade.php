      <!-- TAB 2: DASHBOARD ANGGOTA                                 -->
      <!-- ======================================================== -->
      <section id="tab-anggota-dashboard" class="tab-page hidden space-y-6">
        <div>
          <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Dashboard Anggota</h2>
          <p class="text-xs text-slate-500 font-medium">Informasi keanggotaan dan statistik perpustakaan SMKN 1 Metro.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div class="lg:col-span-2 space-y-6">
            <!-- Profil Petugas yang Login -->
            <div class="bg-white p-4 sm:p-6 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)]">
              <div class="flex items-center gap-2 font-bold text-sm text-slate-800 border-b border-slate-100 pb-3 mb-3 sm:mb-4">
                <i data-lucide="user" class="w-4 h-4 text-sky-600"></i>
                <span>Profil Petugas yang Sedang Login</span>
              </div>
              <div class="flex items-start gap-3 sm:gap-5">
                <div class="w-12 h-12 sm:w-20 sm:h-20 rounded-xl bg-sky-700 text-white flex items-center justify-center font-black text-lg sm:text-2xl shadow-sm ring-2 sm:ring-4 ring-sky-100 flex-shrink-0">
                  {{ strtoupper(substr(session('user_name', 'P'), 0, 1)) }}
                </div>
                <div class="flex-1 grid grid-cols-2 gap-x-3 gap-y-2 sm:gap-4 text-xs min-w-0">
                  <div class="col-span-2 sm:col-span-1 min-w-0">
                    <span class="text-slate-400 block text-[10px] sm:text-[11px] font-medium">Nama Petugas</span>
                    <span class="font-extrabold text-sky-900 text-sm sm:text-base leading-tight block truncate">{{ session('user_name', 'Admin Perpustakaan') }}</span>
                  </div>
                  <div class="min-w-0">
                    <span class="text-slate-400 block text-[10px] sm:text-[11px] font-medium">Role / Jabatan</span>
                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-black bg-sky-100 text-sky-800 uppercase tracking-wide mt-0.5">{{ session('user_role', 'petugas') }}</span>
                  </div>
                  <div class="min-w-0">
                    <span class="text-slate-400 block text-[10px] sm:text-[11px] font-medium">Status Akses</span>
                    <span class="inline-flex items-center gap-1 mt-0.5 text-[10px] sm:text-xs font-bold text-sky-700 bg-sky-50 px-1.5 sm:px-2 py-0.5 rounded-full border border-sky-200">
                      <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-sky-500 flex-shrink-0"></span>
                      <span class="truncate">Aktif</span>
                    </span>
                  </div>
                  <div class="min-w-0">
                    <span class="text-slate-400 block text-[10px] sm:text-[11px] font-medium">Sesi Login</span>
                    <span class="font-mono text-slate-700 font-semibold text-[11px] sm:text-xs block truncate">{{ now()->format('d/m/Y H:i') }}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Kartu ID Digital Petugas -->
            <div class="bg-white p-4 sm:p-6 rounded-xl border border-slate-200 space-y-4">
              <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2 font-bold text-sm text-slate-800">
                  <i data-lucide="credit-card" class="w-4 h-4 text-sky-700" aria-hidden="true"></i>
                  <span>Kartu ID Digital Petugas</span>
                </div>
                <button type="button" onclick="window.print()" class="no-print min-h-[44px] px-3 bg-white border border-sky-700 text-sky-700 hover:bg-sky-50 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 transition-colors">
                  <i data-lucide="printer" class="w-4 h-4" aria-hidden="true"></i>
                  <span>Cetak Kartu</span>
                </button>
              </div>
              <div class="relative bg-sky-700 text-white p-4 sm:p-6 rounded-xl border border-sky-800 overflow-hidden max-w-lg mx-auto">
                <div class="flex items-start justify-between gap-2 relative z-10">
                  <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-lg sm:rounded-xl bg-sky-600 border border-white/30 flex items-center justify-center font-black text-white text-xs sm:text-sm shadow-sm flex-shrink-0">SMK</div>
                    <div class="min-w-0">
                      <h4 class="font-black text-xs sm:text-sm tracking-wide leading-tight">SMKN 1 METRO</h4>
                      <p class="text-[10px] sm:text-[11px] text-amber-300 font-bold uppercase tracking-wider leading-tight">Petugas Perpustakaan</p>
                    </div>
                  </div>
                  <span class="px-2 sm:px-3 py-1 bg-sky-400 text-sky-950 rounded-full text-[10px] sm:text-[11px] font-black flex items-center gap-1 shadow flex-shrink-0"><span class="w-1.5 h-1.5 rounded-full bg-sky-900"></span> AKTIF</span>
                </div>
                <div class="mt-4 sm:mt-6 flex items-end justify-between gap-3 relative z-10">
                  <div class="min-w-0">
                    <h3 class="text-sm sm:text-lg font-black tracking-tight text-white truncate">{{ session('user_name', 'Admin Perpustakaan') }}</h3>
                    <p class="text-[11px] sm:text-xs text-sky-200 font-mono truncate">Perpustakaan SMKN 1 Metro</p>
                    <span class="inline-block mt-1.5 sm:mt-2 px-2 sm:px-2.5 py-0.5 bg-amber-400 text-sky-950 text-[10px] sm:text-[11px] rounded-lg font-black uppercase shadow">{{ session('user_role', 'PETUGAS') }}</span>
                  </div>
                  <div class="bg-white p-1.5 sm:p-2 rounded-lg sm:rounded-xl shadow-sm flex flex-col items-center flex-shrink-0">
                    <svg id="member-barcode" class="w-24 sm:w-36 h-10 sm:h-12"></svg>
                  </div>
                </div>
              </div>
            </div>

            <!-- Ubah Password Petugas -->
            <form action="{{ route('perpus.password.update') }}" method="POST" class="no-print bg-white p-4 sm:p-6 rounded-xl border border-slate-200 space-y-4">
              @csrf
              <div class="flex items-center gap-2 font-bold text-sm text-slate-800 border-b border-slate-100 pb-3">
                <i data-lucide="lock" class="w-4 h-4 text-sky-700" aria-hidden="true"></i>
                <span>Ubah Password Petugas</span>
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Password Lama</label>
                  <input type="password" name="password_lama" required autocomplete="current-password" class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl" />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Password Baru</label>
                  <input type="password" name="password_baru" required minlength="6" autocomplete="new-password" class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl" />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Ulangi Password Baru</label>
                  <input type="password" name="password_baru_confirmation" required minlength="6" autocomplete="new-password" class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl" />
                </div>
              </div>
              <div class="flex justify-end">
                <button type="submit" class="w-full sm:w-auto min-h-[44px] px-5 bg-sky-700 hover:bg-sky-800 text-white rounded-xl text-sm font-bold transition-colors">
                  Simpan Password Baru
                </button>
              </div>
            </form>
          </div>

          <!-- Statistik & Info -->
          <div class="space-y-5">
            <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] space-y-4">
              <div class="flex items-center gap-2 font-bold text-sm text-slate-800 border-b border-slate-100 pb-3">
                <i data-lucide="bar-chart-2" class="w-4 h-4 text-sky-600"></i>
                <span>Statistik Perpustakaan</span>
              </div>
              <div class="grid grid-cols-2 gap-2 sm:gap-2.5 text-xs">
                <div class="p-2.5 sm:p-3 rounded-xl bg-sky-50/60 border border-slate-200/70">
                  <span class="font-bold text-slate-700 block text-[11px] sm:text-xs leading-tight">Total Koleksi Buku</span>
                  <span class="text-lg font-black text-sky-700 mt-1 block">{{ $bukuList->count() }}</span>
                </div>
                <div class="p-2.5 sm:p-3 rounded-xl bg-sky-50/60 border border-sky-100">
                  <span class="font-bold text-slate-700 block text-[11px] sm:text-xs leading-tight">Siswa Terdaftar</span>
                  <span class="text-lg font-black text-sky-700 mt-1 block">{{ $anggotaList->where('role','siswa')->count() }}</span>
                </div>
                <div class="p-2.5 sm:p-3 rounded-xl bg-amber-50 border border-amber-200">
                  <span class="font-bold text-amber-900 block text-[11px] sm:text-xs leading-tight">Buku Dipinjam</span>
                  <span class="font-black text-amber-700 text-lg mt-1 block">{{ $transaksiList->where('status','dipinjam')->count() }}</span>
                </div>
                <div class="p-2.5 sm:p-3 rounded-xl bg-rose-50 border border-rose-100">
                  <span class="font-bold text-rose-700 block text-[11px] sm:text-xs leading-tight">Transaksi Terlambat</span>
                  <span class="font-black text-rose-700 text-lg mt-1 block">{{ $transaksiList->where('status','terlambat')->count() }}</span>
                </div>
              </div>
            </div>
            <div class="bg-sky-50 p-4 sm:p-5 rounded-xl border border-sky-200 shadow-sm space-y-3">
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

            <!-- Ubah Password Petugas -->
            <form action="{{ route('perpus.password.update') }}" method="POST" class="no-print bg-white p-4 sm:p-6 rounded-xl border border-slate-200 space-y-4">
              @csrf
              <div class="flex items-center gap-2 font-bold text-sm text-slate-800 border-b border-slate-100 pb-3">
                <i data-lucide="lock" class="w-4 h-4 text-sky-700" aria-hidden="true"></i>
                <span>Ubah Password Petugas</span>
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Password Lama</label>
                  <input type="password" name="password_lama" required autocomplete="current-password" class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl" />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Password Baru</label>
                  <input type="password" name="password_baru" required minlength="6" autocomplete="new-password" class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl" />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Ulangi Password Baru</label>
                  <input type="password" name="password_baru_confirmation" required minlength="6" autocomplete="new-password" class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl" />
                </div>
              </div>
              <div class="flex justify-end">
                <button type="submit" class="w-full sm:w-auto min-h-[44px] px-5 bg-sky-700 hover:bg-sky-800 text-white rounded-xl text-sm font-bold transition-colors">
                  Simpan Password Baru
                </button>
              </div>
            </form>
          </div>
        </div>
      </section>


      <!-- ======================================================== -->
