      <!-- TAB 3: KELOLA SISWA & PETUGAS (CRUD LENGKAP)             -->
      <!-- ======================================================== -->
      <section id="tab-petugas" class="tab-page hidden space-y-6">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Kelola Siswa &amp; Petugas</h2>
            <p class="text-sm text-slate-600 mt-1">Kelola akun siswa dan petugas perpustakaan SMKN 1 Metro.</p>
          </div>
          <div class="grid grid-cols-2 sm:flex items-center gap-2">
            <button onclick="openModalTambahAnggota()" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 bg-sky-700 hover:bg-sky-800 text-white rounded-xl text-xs sm:text-sm font-bold transition-colors">
              <i data-lucide="user-plus" class="w-4 h-4" aria-hidden="true"></i>
              <span>+ Siswa</span>
            </button>
            <button onclick="openModalTambahPetugas()" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 bg-white border border-sky-700 text-sky-700 hover:bg-sky-50 rounded-xl text-xs sm:text-sm font-bold transition-colors">
              <i data-lucide="shield-plus" class="w-4 h-4" aria-hidden="true"></i>
              <span>+ Petugas</span>
            </button>
          </div>
        </div>

        <!-- Stat Cards -->
        <div class="grid grid-cols-2 gap-3">
          <div class="bg-white p-3.5 sm:p-5 rounded-xl border border-slate-200 flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-sky-700 text-white flex items-center justify-center flex-shrink-0">
              <i data-lucide="graduation-cap" class="w-5 h-5" aria-hidden="true"></i>
            </div>
            <div class="min-w-0">
              <p class="text-xl sm:text-3xl font-black text-sky-700 leading-none tabular-nums">{{ $anggotaList->where('role', 'siswa')->count() }}</p>
              <h4 class="text-xs sm:text-sm font-bold text-slate-700 mt-1 leading-tight">Total Siswa</h4>
            </div>
          </div>
          <div class="bg-white p-3.5 sm:p-5 rounded-xl border border-slate-200 flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-sky-700 text-white flex items-center justify-center flex-shrink-0">
              <i data-lucide="shield-check" class="w-5 h-5" aria-hidden="true"></i>
            </div>
            <div class="min-w-0">
              <p class="text-xl sm:text-3xl font-black text-sky-700 leading-none tabular-nums">{{ $petugasList->count() }}</p>
              <h4 class="text-xs sm:text-sm font-bold text-slate-700 mt-1 leading-tight">Total Petugas</h4>
            </div>
          </div>
        </div>

        <!-- ==================== TABEL SISWA ==================== -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
          <!-- Header Tabel Siswa -->
          <div class="p-4 bg-sky-50 border-b border-sky-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
              <div class="w-9 h-9 rounded-xl bg-sky-700 text-white flex items-center justify-center flex-shrink-0">
                <i data-lucide="users" class="w-4 h-4" aria-hidden="true"></i>
              </div>
              <div>
                <h3 class="font-extrabold text-sm text-slate-900">Daftar Akun Siswa</h3>
                <p class="text-xs text-slate-600">Password default: <strong class="text-sky-700">1234567</strong></p>
              </div>
            </div>

            <!-- Controls: Dropdown Tampilkan Data + Filter Kelas + Search -->
            <div class="grid grid-cols-2 sm:flex items-center gap-2">
              <!-- Dropdown Jumlah Baris -->
              <div class="flex items-center gap-1.5 bg-white border border-slate-200 rounded-xl px-2.5 min-h-[44px] text-xs">
                <span class="text-xs text-slate-600 font-medium hidden sm:inline">Tampilkan:</span>
                <select id="per-page-siswa" aria-label="Jumlah baris per halaman" onchange="changePerPageSiswa()" class="w-full text-base sm:text-xs font-bold text-slate-800 bg-transparent focus:outline-none cursor-pointer">
                  <option value="5">5 baris</option>
                  <option value="10" selected>10 baris</option>
                  <option value="25">25 baris</option>
                  <option value="50">50 baris</option>
                  <option value="all">Semua</option>
                </select>
              </div>

              <!-- Filter Kelas -->
              <div class="bg-white border border-slate-200 rounded-xl px-2.5 min-h-[44px] flex items-center">
                <select id="filter-kelas-siswa" aria-label="Filter kelas siswa" onchange="filterSiswaTable()" class="w-full text-base sm:text-xs font-semibold text-slate-800 bg-transparent focus:outline-none cursor-pointer">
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
              <div class="relative col-span-2 sm:w-56">
                <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-500" aria-hidden="true"></i>
                <input type="text" id="search-siswa" aria-label="Cari nama, NIS, atau kelas siswa" oninput="filterSiswaTable()" placeholder="Cari nama / NIS / kelas..." class="pl-9 pr-3 min-h-[44px] text-base sm:text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-700/30 w-full bg-white">
              </div>

              <span class="text-xs text-slate-600 whitespace-nowrap hidden lg:inline">Total: <strong class="text-sky-700" id="count-siswa">{{ $anggotaList->where('role','siswa')->count() }}</strong></span>
            </div>
          </div>

          <div class="p-3 lg:p-0 lg:overflow-x-auto">
            <table class="block lg:table w-full text-left text-sm lg:text-xs" id="table-siswa">
              <thead class="hidden lg:table-header-group">
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                  <th class="py-3 px-4">No</th>
                  <th class="py-3 px-4">Nama Siswa</th>
                  <th class="py-3 px-4">NIS/NISN</th>
                  <th class="py-3 px-4">Kelas</th>
                  <th class="py-3 px-3 text-center">Status</th>
                  <th class="py-3 px-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody class="block lg:table-row-group space-y-2.5 lg:space-y-0 lg:divide-y lg:divide-slate-100 text-slate-700" id="tbody-siswa">
                @forelse($anggotaList->where('role','siswa') as $index => $a)
                <tr class="row-siswa grid grid-cols-[minmax(0,1fr)_auto] gap-x-3 gap-y-2 p-3.5 bg-slate-50/70 border border-slate-200 rounded-xl lg:table-row lg:bg-transparent lg:border-0 lg:rounded-none lg:hover:bg-sky-50/40 transition-colors" data-nama="{{ strtolower($a->nama_lengkap) }}" data-nis="{{ strtolower($a->nis_nip) }}" data-kelas="{{ strtolower($a->kelas_jabatan) }}">
                  <td class="hidden lg:table-cell py-3 px-4 text-slate-500 font-semibold text-xs">{{ $index + 1 }}</td>
                  <td class="col-start-1 row-start-1 min-w-0 lg:py-3 lg:px-4">
                    <div class="flex items-center gap-2.5 min-w-0">
                      <div class="w-9 h-9 rounded-xl bg-sky-700 text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                        {{ strtoupper(substr($a->nama_lengkap, 0, 1)) }}
                      </div>
                      <div class="min-w-0">
                        <p class="font-bold text-slate-900 text-sm lg:text-xs leading-tight truncate">{{ $a->nama_lengkap }}</p>
                        <p class="text-xs text-slate-600 lg:hidden font-mono mt-0.5">{{ $a->nis_nip }} &bull; {{ $a->kelas_jabatan ?? '-' }}</p>
                      </div>
                    </div>
                  </td>
                  <td class="hidden lg:table-cell py-3 px-4 font-mono font-bold text-sky-700 text-xs whitespace-nowrap">{{ $a->nis_nip }}</td>
                  <td class="hidden lg:table-cell py-3 px-4">
                    <span class="px-2 py-1 rounded-lg text-xs font-bold bg-sky-50 text-sky-800 border border-slate-200 whitespace-nowrap">{{ $a->kelas_jabatan ?? '-' }}</span>
                  </td>
                  <td class="hidden lg:table-cell py-3 px-3 text-center">
                    <span class="px-2 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800 border border-sky-200">Aktif</span>
                  </td>
                  <td class="col-start-2 row-start-1 self-center lg:py-3 lg:px-3 lg:text-center">
                    <div class="flex items-center justify-end lg:justify-center gap-1.5">
                      <button onclick="openEditSiswa({{ json_encode($a) }})" aria-label="Edit {{ $a->nama_lengkap }}" class="min-w-[44px] min-h-[44px] lg:min-w-[36px] lg:min-h-[36px] flex items-center justify-center text-sky-700 hover:bg-sky-100 rounded-xl transition-colors border border-sky-200 bg-white" title="Edit Siswa">
                        <i data-lucide="pencil" class="w-4 h-4" aria-hidden="true"></i>
                      </button>
                      <form action="{{ route('perpus.anggota.destroy', $a->nis_nip) }}" method="POST" onsubmit="return confirm('Hapus akun siswa {{ $a->nama_lengkap }}? Data tidak bisa dipulihkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" aria-label="Hapus {{ $a->nama_lengkap }}" class="min-w-[44px] min-h-[44px] lg:min-w-[36px] lg:min-h-[36px] flex items-center justify-center text-rose-700 hover:bg-rose-100 rounded-xl transition-colors border border-rose-200 bg-white" title="Hapus Siswa">
                          <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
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
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
          <!-- Header Tabel Petugas -->
          <div class="p-4 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
              <div class="w-9 h-9 rounded-xl bg-sky-700 text-white flex items-center justify-center flex-shrink-0">
                <i data-lucide="shield" class="w-4 h-4" aria-hidden="true"></i>
              </div>
              <div>
                <h3 class="font-extrabold text-sm text-slate-900">Daftar Akun Petugas</h3>
                <p class="text-xs text-slate-600">Pengelola sistem perpustakaan SMKN 1 Metro</p>
              </div>
            </div>
            <span class="text-xs text-slate-600">Total: <strong class="text-sky-700">{{ $petugasList->count() }}</strong> petugas</span>
          </div>
          <div class="p-3 lg:p-0 lg:overflow-x-auto">
            <table class="block lg:table w-full text-left text-sm lg:text-xs">
              <thead class="hidden lg:table-header-group">
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                  <th class="py-3 px-4">ID</th>
                  <th class="py-3 px-4">Nama Petugas</th>
                  <th class="py-3 px-4">Username Login</th>
                  <th class="py-3 px-3 text-center">Peran</th>
                  <th class="py-3 px-3 text-center">Status</th>
                  <th class="py-3 px-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody class="block lg:table-row-group space-y-2.5 lg:space-y-0 lg:divide-y lg:divide-slate-100 text-slate-700">
                @forelse($petugasList as $p)
                <tr class="grid grid-cols-[minmax(0,1fr)_auto] gap-x-3 gap-y-2 p-3.5 bg-slate-50/70 border border-slate-200 rounded-xl lg:table-row lg:bg-transparent lg:border-0 lg:rounded-none lg:hover:bg-sky-50/40 transition-colors">
                  <td class="hidden lg:table-cell py-3 px-4 font-mono font-bold text-sky-700 text-xs">PTG{{ str_pad($p->id_petugas, 3, '0', STR_PAD_LEFT) }}</td>
                  <td class="col-start-1 row-start-1 min-w-0 lg:py-3 lg:px-4">
                    <div class="flex items-center gap-2.5 min-w-0">
                      <div class="w-9 h-9 rounded-xl bg-sky-700 text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                        {{ strtoupper(substr($p->nama_petugas, 0, 1)) }}
                      </div>
                      <div class="min-w-0">
                        <span class="font-bold text-slate-900 text-sm lg:text-xs block truncate">{{ $p->nama_petugas }}</span>
                        <span class="text-xs text-slate-600 font-mono block lg:hidden">@ {{ $p->username }} &bull; {{ $p->role === 'admin' ? 'Admin' : 'Petugas' }}</span>
                      </div>
                    </div>
                  </td>
                  <td class="hidden lg:table-cell py-3 px-4 font-mono text-slate-600 text-xs">{{ $p->username }}</td>
                  <td class="hidden lg:table-cell py-3 px-3 text-center">
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $p->role === 'admin' ? 'bg-slate-100 text-slate-800 border border-slate-300' : 'bg-sky-100 text-sky-800 border border-sky-200' }} uppercase">
                      {{ $p->role === 'admin' ? 'Admin' : 'Petugas' }}
                    </span>
                  </td>
                  <td class="hidden lg:table-cell py-3 px-3 text-center">
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $p->status_aktif === 'Aktif' ? 'bg-sky-100 text-sky-800 border border-sky-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                      {{ $p->status_aktif }}
                    </span>
                  </td>
                  <td class="col-start-2 row-start-1 self-center lg:py-3 lg:px-3 lg:text-center">
                    <div class="flex items-center justify-end lg:justify-center gap-1.5">
                      <button onclick="openEditPetugas({{ json_encode($p) }})" aria-label="Edit {{ $p->nama_petugas }}" class="min-w-[44px] min-h-[44px] lg:min-w-[36px] lg:min-h-[36px] flex items-center justify-center text-sky-700 hover:bg-sky-100 rounded-xl transition-colors border border-sky-200 bg-white" title="Edit Petugas">
                        <i data-lucide="pencil" class="w-4 h-4" aria-hidden="true"></i>
                      </button>
                      @if($p->id_petugas != session('user_id'))
                      <form action="{{ route('perpus.petugas.destroy', $p->id_petugas) }}" method="POST" onsubmit="return confirm('Hapus akun petugas {{ $p->nama_petugas }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" aria-label="Hapus {{ $p->nama_petugas }}" class="min-w-[44px] min-h-[44px] lg:min-w-[36px] lg:min-h-[36px] flex items-center justify-center text-rose-700 hover:bg-rose-100 rounded-xl transition-colors border border-rose-200 bg-white" title="Hapus Petugas">
                          <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
                        </button>
                      </form>
                      @else
                      <span class="min-w-[44px] min-h-[44px] lg:min-w-[36px] lg:min-h-[36px] flex items-center justify-center text-slate-400 rounded-xl border border-slate-200 bg-white" title="Tidak bisa hapus akun sendiri">
                        <i data-lucide="lock" class="w-4 h-4" aria-hidden="true"></i>
                      </span>
                      @endif
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="py-8 text-center text-slate-500">Belum ada petugas terdaftar.</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- ======================================================== -->
