    <!-- ==================== MOBILE BOTTOM NAVIGATION (MAX 4) ==================== -->
    <nav aria-label="Navigasi utama mobile" class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 grid grid-cols-4 gap-1 px-2 pt-1.5 z-30" style="padding-bottom: max(env(safe-area-inset-bottom), 6px);">
      <button type="button" onclick="navigateTab('sirkulasi')" id="mob-btn-sirkulasi" class="flex flex-col items-center justify-center text-sky-700 bg-sky-50 rounded-xl gap-0.5 py-1.5 min-h-[48px] font-bold text-xs">
        <i data-lucide="arrow-left-right" class="w-5 h-5" aria-hidden="true"></i>
        <span>Sirkulasi</span>
      </button>
      <button type="button" onclick="navigateTab('katalog')" id="mob-btn-katalog" class="flex flex-col items-center justify-center text-slate-600 hover:text-sky-700 rounded-xl gap-0.5 py-1.5 min-h-[48px] font-semibold text-xs">
        <i data-lucide="book" class="w-5 h-5" aria-hidden="true"></i>
        <span>Katalog</span>
      </button>
      <button type="button" onclick="navigateTab('buku-hilang')" id="mob-btn-buku-hilang" class="flex flex-col items-center justify-center text-slate-600 hover:text-sky-700 rounded-xl gap-0.5 py-1.5 min-h-[48px] font-semibold text-xs">
        <i data-lucide="alert-circle" class="w-5 h-5" aria-hidden="true"></i>
        <span>Kasus</span>
      </button>
      <button type="button" onclick="toggleMobileMoreMenu()" id="mob-btn-lainnya" aria-expanded="false" aria-controls="mobile-more-sheet" class="flex flex-col items-center justify-center text-slate-600 hover:text-sky-700 rounded-xl gap-0.5 py-1.5 min-h-[48px] font-semibold text-xs">
        <i data-lucide="menu" class="w-5 h-5" aria-hidden="true"></i>
        <span>Menu</span>
      </button>
    </nav>

    <!-- Sheet Menu Lainnya (Mobile) -->
    <div id="mobile-more-sheet" class="md:hidden hidden fixed inset-0 z-40" role="dialog" aria-modal="true" aria-label="Menu lainnya">
      <div class="absolute inset-0 bg-slate-900/50" onclick="closeMobileMoreMenu()"></div>
      <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-2xl border-t border-slate-200 p-4 space-y-2" style="padding-bottom: max(env(safe-area-inset-bottom), 16px);">
        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
          <span class="font-extrabold text-sm text-slate-900">Menu Lainnya</span>
          <button type="button" onclick="closeMobileMoreMenu()" aria-label="Tutup menu" class="min-w-[44px] min-h-[44px] flex items-center justify-center text-slate-600 hover:text-slate-900 rounded-xl">
            <i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i>
          </button>
        </div>
        <button type="button" onclick="navigateTab('petugas'); closeMobileMoreMenu();" id="mob-btn-petugas" class="w-full min-h-[48px] flex items-center gap-3 px-4 rounded-xl text-sm font-semibold text-slate-700 hover:bg-sky-50 hover:text-sky-700">
          <i data-lucide="users" class="w-5 h-5" aria-hidden="true"></i>
          <span>Kelola Siswa &amp; Petugas</span>
        </button>
        <button type="button" onclick="navigateTab('anggota-dashboard'); closeMobileMoreMenu();" id="mob-btn-anggota-dashboard" class="w-full min-h-[48px] flex items-center gap-3 px-4 rounded-xl text-sm font-semibold text-slate-700 hover:bg-sky-50 hover:text-sky-700">
          <i data-lucide="id-card" class="w-5 h-5" aria-hidden="true"></i>
          <span>Profil &amp; Kartu Petugas</span>
        </button>
        <button type="button" onclick="navigateTab('kunjungan'); closeMobileMoreMenu();" id="mob-btn-kunjungan" class="w-full min-h-[48px] flex items-center gap-3 px-4 rounded-xl text-sm font-semibold text-slate-700 hover:bg-sky-50 hover:text-sky-700">
          <i data-lucide="user-check" class="w-5 h-5" aria-hidden="true"></i>
          <span>Data Kunjungan</span>
        </button>
        <button type="button" onclick="navigateTab('pengaturan'); closeMobileMoreMenu();" id="mob-btn-pengaturan" class="w-full min-h-[48px] flex items-center gap-3 px-4 rounded-xl text-sm font-semibold text-slate-700 hover:bg-sky-50 hover:text-sky-700">
          <i data-lucide="sliders-horizontal" class="w-5 h-5" aria-hidden="true"></i>
          <span>Pengaturan Sistem</span>
        </button>
      </div>
    </div>
