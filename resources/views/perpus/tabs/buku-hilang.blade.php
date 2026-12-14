<!-- ======================================================== -->
      <!-- TAB 5: BUKU HILANG / RUSAK                               -->
      <!-- ======================================================== -->
      <section id="tab-buku-hilang" class="tab-page hidden space-y-4 sm:space-y-5">

        <div>
          <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Buku Hilang / Rusak</h2>
          <p class="text-xs sm:text-sm text-slate-500 mt-1">Laporan kehilangan atau kerusakan berat dan status penggantian.</p>
        </div>

        <!-- Kartu statistik sekaligus tombol filter -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3">
          @php
            $ringkasan = [
              ['', 'Semua', $kasusList->count(), 'text-slate-900'],
              ['Belum Lunas', 'Belum Lunas', $kasusList->where('status_penyelesaian', 'Belum Lunas')->count(), 'text-rose-600'],
              ['Sudah Diganti', 'Diganti', $kasusList->where('status_penyelesaian', 'Sudah Diganti')->count(), 'text-amber-600'],
              ['Selesai', 'Selesai', $kasusList->where('status_penyelesaian', 'Selesai')->count(), 'text-emerald-600'],
            ];
          @endphp
          @foreach($ringkasan as [$nilai, $label, $jumlah, $warna])
            <button type="button" data-filter-kasus="{{ $nilai }}" aria-pressed="{{ $nilai === '' ? 'true' : 'false' }}" onclick="filterKasus(this)"
              class="min-w-0 flex flex-col items-center sm:items-start justify-center min-h-[72px] sm:min-h-[92px] px-1 sm:px-4 rounded-2xl border border-slate-200 bg-white transition hover:border-sky-300 aria-pressed:border-sky-500 aria-pressed:bg-sky-50 aria-pressed:ring-1 aria-pressed:ring-sky-500">
              <span class="text-[22px] sm:text-3xl font-extrabold leading-none tabular-nums {{ $warna }}">{{ $jumlah }}</span>
              <span class="mt-1.5 text-[11px] sm:text-xs font-semibold leading-tight text-slate-600 whitespace-nowrap">{{ $label }}</span>
            </button>
          @endforeach
        </div>

        <!-- Daftar kasus: kartu di HP, tabel di desktop -->
        <div class="lg:bg-white lg:rounded-2xl lg:border lg:border-slate-200 lg:overflow-x-auto">
          <table class="block lg:table w-full text-left text-sm">
            <thead class="hidden lg:table-header-group">
              <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[11px]">
                <th class="py-3 pl-5 pr-3">ID Kasus</th>
                <th class="py-3 px-3">Buku Terkait</th>
                <th class="py-3 px-3">Tanggal Laporan</th>
                <th class="py-3 px-3 text-center">Jenis</th>
                <th class="py-3 px-3 text-right">Biaya Ganti</th>
                <th class="py-3 pl-3 pr-5 text-center">Status</th>
              </tr>
            </thead>
            <tbody class="block lg:table-row-group space-y-3 lg:space-y-0 lg:divide-y lg:divide-slate-100">
              @forelse($kasusList as $k)
              @php
                $gayaStatus = match($k->status_penyelesaian) {
                  'Belum Lunas' => 'bg-rose-50 text-rose-700',
                  'Sudah Diganti' => 'bg-amber-50 text-amber-700',
                  'Selesai' => 'bg-emerald-50 text-emerald-700',
                  default => 'bg-slate-100 text-slate-700',
                };
              @endphp
              <tr class="baris-kasus grid grid-cols-[minmax(0,1fr)_auto] gap-x-3 p-4 bg-white border border-slate-200 rounded-2xl shadow-sm lg:table-row lg:border-0 lg:rounded-none lg:shadow-none lg:hover:bg-slate-50/70" data-status="{{ $k->status_penyelesaian }}">
                <td class="col-start-1 row-start-1 self-center font-mono text-[11px] lg:text-xs text-slate-400 lg:text-sky-700 lg:font-bold lg:py-4 lg:pl-5 lg:pr-3 lg:whitespace-nowrap">HLG-{{ str_pad($k->id_hilang, 5, '0', STR_PAD_LEFT) }}</td>

                <td class="col-span-2 row-start-2 mt-2 min-w-0 text-[15px] lg:text-sm font-bold leading-5 text-slate-900 lg:mt-0 lg:py-4 lg:px-3">{{ $k->buku->judul_buku ?? 'Buku' }}</td>

                <td class="col-start-1 row-start-3 self-center mt-1 text-xs text-slate-500 tabular-nums lg:mt-0 lg:text-[13px] lg:py-4 lg:px-3 lg:whitespace-nowrap">
                  {{ $k->tanggal_laporan ? \Carbon\Carbon::parse($k->tanggal_laporan)->locale('id')->translatedFormat('d M Y') : '-' }}
                </td>

                <td class="col-start-2 row-start-3 justify-self-end mt-1 lg:mt-0 lg:py-4 lg:px-3 lg:text-center">
                  <span class="inline-flex items-center h-6 px-2.5 rounded-full text-[11px] font-bold {{ $k->jenis_kasus === 'Hilang' ? 'bg-amber-100 text-amber-800' : 'bg-purple-100 text-purple-800' }}">{{ $k->jenis_kasus }}</span>
                </td>

                <td class="col-span-2 row-start-4 mt-3 flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2.5 lg:table-cell lg:mt-0 lg:rounded-none lg:bg-transparent lg:py-4 lg:text-right lg:whitespace-nowrap">
                  <span class="text-xs text-slate-500 lg:hidden">Biaya ganti</span>
                  <span class="text-base lg:text-sm font-extrabold text-slate-900 tabular-nums">Rp {{ number_format($k->biaya_ganti, 0, ',', '.') }}</span>
                </td>

                <td class="col-start-2 row-start-1 justify-self-end lg:py-4 lg:pl-3 lg:pr-5 lg:text-center">
                  <form action="{{ route('perpus.kasus.status', $k->id_hilang) }}" method="POST" class="inline-block">
                    @csrf
                    @method('PATCH')
                    <select name="status_penyelesaian" aria-label="Ubah status kasus" onchange="this.form.submit()" class="min-h-[36px] px-2.5 py-1 rounded-lg text-xs font-bold border border-slate-200 cursor-pointer {{ $gayaStatus }}">
                      @foreach(['Belum Lunas', 'Sudah Diganti', 'Selesai'] as $st)
                        <option value="{{ $st }}" {{ $k->status_penyelesaian === $st ? 'selected' : '' }}>{{ $st }}</option>
                      @endforeach
                    </select>
                  </form>
                </td>
              </tr>
              @empty
              <tr class="block lg:table-row">
                <td colspan="6" class="block lg:table-cell py-12 text-center text-sm text-slate-400 bg-white rounded-2xl">Belum ada laporan buku hilang atau rusak.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
          <p id="kasus-kosong" class="hidden py-10 text-center text-sm text-slate-400">Tidak ada kasus dengan status ini.</p>
        </div>

        <script>
          function filterKasus(tombol) {
            const status = tombol.dataset.filterKasus;
            let tampil = 0;
            document.querySelectorAll('#tab-buku-hilang .baris-kasus').forEach(function (baris) {
              const cocok = status === '' || baris.dataset.status === status;
              baris.style.display = cocok ? '' : 'none';
              if (cocok) tampil++;
            });
            document.querySelectorAll('#tab-buku-hilang [data-filter-kasus]').forEach(function (b) {
              b.setAttribute('aria-pressed', b === tombol ? 'true' : 'false');
            });
            const adaData = document.querySelector('#tab-buku-hilang .baris-kasus') !== null;
            document.getElementById('kasus-kosong').classList.toggle('hidden', tampil > 0 || !adaData);
          }
        </script>
      </section>