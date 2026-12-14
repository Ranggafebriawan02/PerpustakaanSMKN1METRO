      <!-- TAB 1: KATALOG BUKU (LIVE SEARCH AJAX)                   -->
      <!-- ======================================================== -->
      <section id="tab-katalog" class="tab-page hidden space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
              <span>Katalog Buku Perpustakaan</span>
              
            </h2>
            <p class="text-xs text-slate-500 font-medium">Jelajahi dan temukan koleksi bahan pustaka SMKN 1 Metro secara instan.</p>
          </div>
          <button onclick="openModalTambahBuku()" class="min-h-[44px] w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 bg-sky-700 hover:bg-sky-800 text-white rounded-xl text-sm font-bold transition-colors">
            <i data-lucide="plus-circle" class="w-4 h-4" aria-hidden="true"></i>
            <span>Tambah Buku Baru</span>
          </button>
        </div>

        <input type="hidden" id="katalog-tahun-bos-ajax" value="">

        <!-- Filter Card Cerah -->
        <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200 space-y-3">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Search Input dengan Live AJAX Event -->
            <div class="relative sm:col-span-2 lg:col-span-1">
              <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-700" aria-hidden="true"></i>
              <input type="text" id="katalog-search-ajax" aria-label="Cari buku" oninput="onKatalogSearchInput()" placeholder="Judul, penulis, ISBN..." class="w-full min-h-[44px] pl-10 pr-9 text-base sm:text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-700/30 focus:border-sky-700 bg-white font-medium" />
              <div id="search-spinner" class="hidden absolute right-3 top-1/2 -translate-y-1/2">
                <i data-lucide="loader-2" class="w-4 h-4 text-sky-700 animate-spin" aria-hidden="true"></i>
              </div>
            </div>

            <!-- Kategori -->
            <div>
              <select id="katalog-kategori-ajax" aria-label="Filter kategori" onchange="triggerSearchAjax()" class="w-full min-h-[44px] px-3 text-base sm:text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-700/30 bg-white font-medium text-slate-800">
                <option value="">Semua Kategori &amp; Jurusan</option>
                <option value="Akuntansi & Keuangan (AKL)">Akuntansi dan Keuangan Lembaga (AKL)</option>
                <option value="Bisnis Daring & Pemasaran (BDP)">Bisnis Daring dan Pemasaran (BDP)</option>
                <option value="Tata Kelola Perkantoran (OTKP)">Otomatisasi &amp; Tata Kelola Perkantoran (OTKP)</option>
                <option value="Perhotelan">Perhotelan (HTL)</option>
                <option value="Tata Boga">Tata Boga (TBG)</option>
                <option value="Usaha Perjalanan Wisata (UPW)">Usaha Perjalanan Wisata (UPW)</option>
                <option value="Novel & Sastra">Novel, Fiksi &amp; Sastra</option>
                <option value="Umum & Self Improvement">Umum &amp; Pengembangan Diri</option>
              </select>
            </div>

            <!-- Status -->
            <div>
              <select id="katalog-status-ajax" aria-label="Filter status stok" onchange="triggerSearchAjax()" class="w-full min-h-[44px] px-3 text-base sm:text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-700/30 bg-white font-medium text-slate-800">
                <option value="">Semua Status Stok</option>
                <option value="Tersedia">Tersedia (Bisa Dipinjam)</option>
                <option value="Habis">Habis (Stok 0)</option>
              </select>
            </div>

            <!-- Lokasi Rak & Reset -->
            <div class="flex items-center gap-2">
              <select id="katalog-rak-ajax" aria-label="Filter lokasi rak" onchange="triggerSearchAjax()" class="w-full min-h-[44px] px-3 text-base sm:text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-700/30 bg-white font-medium text-slate-800">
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
        <div class="flex flex-wrap items-center justify-between gap-2 text-xs px-1">
          <span class="text-slate-600 font-medium">
            Menampilkan: <strong id="ajax-result-status" class="text-sky-700 font-bold">{{ $bukuList->count() }} judul ({{ number_format($bukuList->sum('stok_total')) }} eksemplar)</strong>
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
                      <div class="relative w-10 h-14 rounded-lg bg-sky-50 border border-sky-200 text-sky-700 font-extrabold text-sm flex items-center justify-center flex-shrink-0 overflow-hidden">
                        <span>{{ strtoupper(substr($b->judul_buku, 0, 1)) }}</span>
                        <img src="{{ $b->cover_url }}" alt="{{ $b->judul_buku }}" loading="lazy" onerror="this.remove()" class="absolute inset-0 w-full h-full object-cover">
                      </div>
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
                    @if($b->tahun_anggaran_bos)
                      <span class="block mt-1 text-[10px] font-bold text-slate-600">BOS {{ $b->tahun_anggaran_bos }}</span>
                    @endif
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
              <div class="relative w-12 h-16 rounded-xl bg-sky-50 border border-sky-200 text-sky-700 font-extrabold text-base flex items-center justify-center flex-shrink-0 overflow-hidden">
                <span>{{ strtoupper(substr($b->judul_buku, 0, 1)) }}</span>
                <img src="{{ $b->cover_url }}" alt="{{ $b->judul_buku }}" loading="lazy" onerror="this.remove()" class="absolute inset-0 w-full h-full object-cover">
              </div>
              <div class="space-y-1">
                <h4 class="font-bold text-xs text-slate-900 leading-tight line-clamp-1">{{ $b->judul_buku }}</h4>
                <p class="text-[11px] text-slate-400 font-medium">{{ $b->penulis }}</p>
                <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                  <span class="px-2 py-0.5 bg-amber-100 text-amber-800 font-bold rounded">{{ $b->lokasi_rak }}</span>
                  @if($b->tahun_anggaran_bos)
                    <span class="px-2 py-0.5 bg-sky-50 text-sky-700 font-bold rounded border border-sky-200">BOS {{ $b->tahun_anggaran_bos }}</span>
                  @endif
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
