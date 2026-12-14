<!-- ======================================================== -->
      <!-- TAB 4: TRANSAKSI SIRKULASI & DETAIL PEMINJAMAN           -->
      <!-- ======================================================== -->
      <section id="tab-sirkulasi" class="tab-page space-y-4 sm:space-y-5">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div>
            <div class="flex flex-wrap items-center gap-2">
              <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Transaksi Peminjaman</h2>
              <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Data Real-time
              </span>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Peminjaman jam pelajaran dan status pengembalian buku siswa.</p>
          </div>
          <div class="no-print flex flex-wrap items-center gap-2">
            <a href="{{ route('perpus.laporan.sirkulasi') }}" class="min-h-[44px] px-3.5 bg-white border border-slate-300 text-slate-800 hover:bg-slate-50 rounded-xl text-xs sm:text-sm font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
              <i data-lucide="download" class="w-4 h-4" aria-hidden="true"></i>
              <span>Ekspor CSV</span>
            </a>
            <button type="button" onclick="window.print()" class="min-h-[44px] px-3.5 bg-white border border-slate-300 text-slate-800 hover:bg-slate-50 rounded-xl text-xs sm:text-sm font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
              <i data-lucide="printer" class="w-4 h-4" aria-hidden="true"></i>
              <span>Cetak</span>
            </button>
            <a href="{{ route('pinjam.cepat') }}" class="inline-flex items-center justify-center gap-2 flex-1 sm:flex-none shrink-0 min-h-[44px] px-5 bg-sky-700 hover:bg-sky-800 text-white rounded-xl text-sm font-bold transition-colors">
              <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
              <span>Pinjam Jam Pelajaran</span>
            </a>
          </div>
        </div>

        <!-- Kartu statistik sekaligus tombol filter -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3">
          @php
            $kartu = [
              ['', 'Semua', $transaksiList->count(), 'text-slate-900', 'bg-slate-400'],
              ['dipinjam', 'Dipinjam', $transaksiList->where('status', 'dipinjam')->count(), 'text-amber-600', 'bg-amber-500'],
              ['dikembalikan', 'Kembali', $transaksiList->where('status', 'dikembalikan')->count(), 'text-emerald-600', 'bg-emerald-500'],
              ['terlambat', 'Terlambat', $transaksiList->where('status', 'terlambat')->count(), 'text-rose-600', 'bg-rose-500'],
            ];
          @endphp
          @foreach($kartu as [$nilai, $label, $jumlah, $warnaAngka, $warnaTitik])
            <button type="button" data-filter-status="{{ $nilai }}" aria-pressed="{{ $nilai === '' ? 'true' : 'false' }}" onclick="pilihStatusPeminjaman(this)"
              class="min-w-0 flex flex-col justify-center min-h-[72px] sm:min-h-[92px] rounded-2xl border border-slate-200 bg-white px-1 py-3 sm:p-4 text-center sm:text-left transition hover:border-sky-300 aria-pressed:border-sky-500 aria-pressed:bg-sky-50 aria-pressed:ring-1 aria-pressed:ring-sky-500">
              <span class="block text-[22px] sm:text-3xl font-extrabold leading-none tabular-nums {{ $warnaAngka }}">{{ $jumlah }}</span>
              <span class="mt-1.5 flex items-center justify-center sm:justify-start gap-1.5 text-[11px] sm:text-xs font-semibold text-slate-600">
                <span class="hidden sm:inline-block w-1.5 h-1.5 rounded-full {{ $warnaTitik }}"></span>{{ $label }}
              </span>
            </button>
          @endforeach
        </div>

        <!-- Pencarian -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
          <div class="relative w-full sm:w-96">
            <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" id="search-peminjaman" onkeyup="filterTabelPeminjaman()" placeholder="Cari nama siswa, buku, kode..."
              class="w-full h-11 pl-10 pr-3 text-base sm:text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-500">
          </div>
          <!-- Select disembunyikan, nilainya diatur oleh kartu di atas -->
          <select id="filter-status-peminjaman" onchange="filterTabelPeminjaman()" class="hidden">
            <option value="">Semua Status</option>
            <option value="dipinjam">Sedang Dipinjam</option>
            <option value="dikembalikan">Sudah Dikembalikan</option>
            <option value="terlambat">Terlambat</option>
          </select>
          <p class="text-xs text-slate-500 px-1">Menampilkan <strong class="text-slate-800" id="total-count-pinjam">{{ $transaksiList->count() }}</strong> transaksi</p>
        </div>

        <!-- Daftar transaksi: kartu di HP, tabel di desktop -->
        <div class="lg:bg-white lg:rounded-2xl lg:border lg:border-slate-200 lg:overflow-x-auto">
          <table class="block lg:table w-full text-left text-sm" id="table-peminjaman-data">
            <thead class="hidden lg:table-header-group">
              <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[11px]">
                <th class="py-3 pl-5 pr-2 w-12">No</th>
                <th class="py-3 px-3">Peminjam</th>
                <th class="py-3 px-3">Buku</th>
                <th class="py-3 px-3">Jadwal</th>
                <th class="py-3 px-3 text-center">Status</th>
                <th class="py-3 pl-3 pr-5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="block lg:table-row-group space-y-3 lg:space-y-0 lg:divide-y lg:divide-slate-100 text-slate-700">
              @forelse($transaksiList as $index => $trx)
              @php
                $isJamPelajaran = str_starts_with($trx->kode_transaksi, 'JP-');
                $detailPertama = $trx->detailTransaksi->first();
                $buku = $detailPertama->buku ?? null;
                $totalBuku = $trx->detailTransaksi->sum('jumlah');
                $jatuhTempo = \Carbon\Carbon::parse($trx->tanggal_jatuh_tempo);
              @endphp
              <tr class="row-peminjaman-item grid grid-cols-[minmax(0,1fr)_auto] gap-x-3 p-4 bg-white border border-slate-200 rounded-2xl shadow-sm lg:table-row lg:border-0 lg:rounded-none lg:shadow-none lg:hover:bg-slate-50/70" data-status="{{ $trx->status }}">
                <td class="hidden lg:table-cell lg:py-4 lg:pl-5 lg:pr-2 text-[13px] text-slate-400 tabular-nums">{{ $index + 1 }}</td>

                <!-- Peminjam -->
                <td class="col-start-1 row-start-1 min-w-0 lg:py-4 lg:px-3">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-sky-100 text-sky-700 text-sm font-bold flex items-center justify-center shrink-0">
                      {{ strtoupper(substr($trx->anggota->nama_lengkap ?? 'U', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                      <p class="cell-nama text-[15px] lg:text-sm font-bold text-slate-900 leading-5 truncate lg:whitespace-normal">{{ $trx->anggota->nama_lengkap ?? 'Umum' }}</p>
                      <p class="text-xs leading-5 text-slate-500 truncate lg:whitespace-normal">{{ $trx->anggota->kelas_jabatan ?? '-' }} &bull; {{ $trx->nis_nip }}</p>
                    </div>
                  </div>
                </td>

                <!-- Buku -->
                <td class="col-span-2 row-start-2 min-w-0 mt-3 pt-3 border-t border-slate-100 lg:border-t-0 lg:mt-0 lg:py-4 lg:px-3">
                  @if($buku)
                    <div class="flex items-start gap-3">
                      <img src="{{ $buku->cover_url }}" alt="Sampul buku" class="w-10 h-14 object-cover rounded-md ring-1 ring-slate-200 shrink-0">
                      <div class="min-w-0">
                        <p class="cell-judul text-sm font-semibold text-slate-900 leading-5 line-clamp-2">{{ $buku->judul_buku }}</p>
                        <p class="text-xs leading-5 text-slate-500">{{ $buku->kategori }} &bull; {{ $buku->lokasi_rak }}</p>
                        @if($totalBuku > 1)
                          <span class="inline-block mt-1 text-[11px] font-semibold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-full">+{{ $totalBuku - 1 }} buku lainnya</span>
                        @endif
                      </div>
                    </div>
                  @else
                    <span class="text-[13px] text-slate-400 italic">Buku tidak ditemukan</span>
                  @endif
                </td>

                <!-- Jadwal + kode -->
                <td class="col-span-2 row-start-3 mt-3 lg:mt-0 lg:py-4 lg:px-3 lg:whitespace-nowrap">
                  <div class="rounded-xl bg-slate-50 p-3 lg:bg-transparent lg:p-0">
                    <dl class="grid grid-cols-2 gap-3 lg:block lg:space-y-1">
                      <div class="lg:flex lg:gap-2">
                        <dt class="text-[11px] leading-4 text-slate-500 lg:w-20">Pinjam</dt>
                        <dd class="mt-0.5 lg:mt-0 text-[13px] leading-4 font-semibold text-slate-700 tabular-nums">{{ \Carbon\Carbon::parse($trx->tanggal_pinjam)->locale('id')->translatedFormat('d M Y') }}</dd>
                      </div>
                      <div class="border-l border-slate-200 pl-3 lg:border-l-0 lg:pl-0 lg:flex lg:gap-2">
                        <dt class="text-[11px] leading-4 text-slate-500 lg:w-20">Jatuh tempo</dt>
                        <dd class="mt-0.5 lg:mt-0 text-[13px] leading-4 font-bold tabular-nums {{ $trx->status === 'terlambat' ? 'text-rose-600' : 'text-slate-900' }}">
                          {{ $jatuhTempo->locale('id')->translatedFormat('d M Y') }}
                          @if($isJamPelajaran && $jatuhTempo->isToday())<span class="block lg:inline text-[11px] font-semibold text-amber-600">Hari ini</span>@endif
                        </dd>
                      </div>
                    </dl>
                  </div>
                  <p class="mt-2 flex flex-wrap items-center justify-between lg:justify-start gap-2">
                    <span class="font-mono text-[11px] text-slate-400">{{ $trx->kode_transaksi }}</span>
                    @if($isJamPelajaran)
                      <span class="text-[11px] font-semibold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-full">Jam Pelajaran</span>
                    @endif
                  </p>
                </td>

                <!-- Status -->
                <td class="col-start-2 row-start-1 self-center lg:py-4 lg:px-3 lg:text-center">
                  @php
                    [$teks, $gaya, $titik] = match($trx->status) {
                      'dipinjam' => ['Dipinjam', 'bg-amber-50 text-amber-700', 'bg-amber-500'],
                      'dikembalikan' => ['Kembali', 'bg-emerald-50 text-emerald-700', 'bg-emerald-500'],
                      default => ['Terlambat', 'bg-rose-50 text-rose-700', 'bg-rose-500'],
                    };
                  @endphp
                  <span class="inline-flex items-center gap-1.5 h-6 px-2.5 whitespace-nowrap rounded-full text-[11px] font-bold {{ $gaya }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $titik }}"></span>{{ $teks }}
                  </span>
                </td>

                <!-- Aksi -->
                <td class="col-span-2 row-start-4 mt-3 lg:mt-0 lg:py-4 lg:pl-3 lg:pr-5">
                  <div class="flex items-center justify-end gap-2">
                    <button type="button" onclick="bukaModalDetailPeminjaman({{ json_encode($trx) }})" title="Lihat Rincian Lengkap" aria-label="Lihat rincian"
                      class="flex-1 lg:flex-none lg:w-9 h-11 lg:h-9 inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 text-[13px] font-bold text-slate-700 hover:text-sky-700 hover:bg-sky-50 transition">
                      <i data-lucide="eye" class="w-4 h-4"></i>
                      <span class="lg:hidden">Detail</span>
                    </button>
                    @if($trx->status === 'dipinjam')
                    <form action="{{ route('perpus.transaksi.kembali', $trx->id_transaksi) }}" method="POST" class="flex-1 lg:flex-none" onsubmit="return confirm('Konfirmasi pengembalian buku untuk transaksi ini?')">
                      @csrf
                      <button type="submit" title="Tandai Sudah Dikembalikan"
                        class="w-full h-11 lg:h-9 px-4 lg:px-3 inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-[13px] font-bold transition">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        <span>Kembalikan</span>
                      </button>
                    </form>
                    @endif
                  </div>
                </td>
              </tr>
              @empty
              <tr class="block lg:table-row">
                <td colspan="6" class="block lg:table-cell py-12 text-center text-slate-400 bg-white rounded-2xl">
                  <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                  Belum ada riwayat peminjaman buku.
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <script>
          function pilihStatusPeminjaman(tombol) {
            document.getElementById('filter-status-peminjaman').value = tombol.dataset.filterStatus;
            document.querySelectorAll('#tab-sirkulasi [data-filter-status]').forEach(function (b) {
              b.setAttribute('aria-pressed', b === tombol ? 'true' : 'false');
            });
            filterTabelPeminjaman();
          }
        </script>
      </section>