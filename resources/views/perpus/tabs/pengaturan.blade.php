      <!-- TAB 6: PENGATURAN KEBIJAKAN PERPUSTAKAAN SEKOLAH (BEBAS DENDA UANG) -->
      <!-- ======================================================== -->
      <section id="tab-pengaturan" class="tab-page hidden space-y-6">
        <div>
          <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
            <span>Pengaturan Kebijakan Perpustakaan</span>
            
          </h2>
          <p class="text-xs text-slate-500 font-medium">Konfigurasi batas peminjaman siswa, sanksi edukatif, dan identitas resmi SMKN 1 Metro.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div class="lg:col-span-2 bg-white p-4 sm:p-6 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] space-y-5">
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
                  <input type="text" name="nama_perpustakaan" value="{{ $pengaturan->nama_perpustakaan ?? 'Perpustakaan SMKN 1 Metro' }}" required class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl font-medium focus:ring-2 focus:ring-sky-500/20" />
                </div>
                <div class="space-y-1.5">
                  <label class="block font-bold text-xs text-slate-700">Nama Kepala Perpustakaan *</label>
                  <input type="text" name="kepala_perpustakaan" value="{{ $pengaturan->kepala_perpustakaan ?? 'Jarwoto, S.Pd.' }}" required class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl font-medium focus:ring-2 focus:ring-sky-500/20" />
                </div>
                <div class="space-y-1.5">
                  <label class="block font-bold text-xs text-slate-700">NIP Kepala Perpustakaan *</label>
                  <input type="text" name="nip_kepala" value="{{ $pengaturan->nip_kepala ?? '-' }}" required class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl font-mono focus:ring-2 focus:ring-sky-500/20" />
                </div>
                <div class="space-y-1.5 sm:col-span-2">
                  <label class="block font-bold text-xs text-slate-700">Jam Operasional Layanan *</label>
                  <input type="text" name="jam_layanan" value="{{ $pengaturan->jam_layanan ?? '07.00 - 15.30 WIB (Senin - Jumat)' }}" required class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl font-medium focus:ring-2 focus:ring-sky-500/20" />
                </div>
              </div>

              <!-- Bagian 3: Tahun Anggaran BOS -->
              <div class="flex items-center gap-2 font-bold text-sm text-slate-800 border-b border-slate-100 pt-3 pb-2">
                <i data-lucide="calendar-range" class="w-4 h-4 text-sky-600"></i>
                <span>3. Tahun Anggaran BOS Tersedia</span>
              </div>

              <div class="space-y-2">
                <p class="text-[11px] text-slate-500 leading-relaxed">
                  Tahun yang ditambahkan di sini akan muncul otomatis di dropdown <strong>Tahun Anggaran BOS</strong> saat petugas input buku, juga di filter katalog.
                </p>
                <div id="tahun-anggaran-chips" class="flex flex-wrap gap-2"></div>
                <div class="flex flex-col sm:flex-row gap-2">
                  <input type="number" id="tahun-anggaran-input" min="2000" max="2100" step="1" placeholder="Contoh: 2027" class="w-full sm:w-40 px-3 py-2 text-xs border border-slate-200 rounded-xl font-bold focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                  <button type="button" onclick="tambahTahunAnggaran()" class="min-h-[40px] px-4 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 rounded-xl text-xs font-bold transition-colors flex items-center justify-center gap-1.5">
                    <i data-lucide="plus" class="w-3.5 h-3.5" aria-hidden="true"></i>
                    <span>Tambah Tahun</span>
                  </button>
                </div>
                <input type="hidden" name="tahun_anggaran_bos" id="tahun-anggaran-hidden" value="{{ json_encode($tahunAnggaranOptions) }}" />
                @error('tahun_anggaran_bos')
                  <p class="text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                @enderror
              </div>

              <div class="pt-3 border-t border-slate-100 flex items-center justify-end">
                <button type="submit" class="w-full sm:w-auto min-h-[44px] px-6 bg-sky-700 hover:bg-sky-800 text-white rounded-xl text-sm font-bold flex items-center justify-center gap-2 transition-colors">
                  <i data-lucide="check" class="w-4 h-4" aria-hidden="true"></i>
                  <span>Simpan Kebijakan Perpustakaan</span>
                </button>
              </div>
            </form>
          </div>

          <!-- Ringkasan Info Kebijakan Aktif -->
          <div class="space-y-4">
            <div class="bg-white p-4 sm:p-6 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] space-y-4">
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
                  <span class="text-amber-800 text-[11px] block font-bold">Tahun Anggaran BOS Aktif</span>
                  <span class="text-sm font-black text-amber-950">{{ implode(' • ', $tahunAnggaranOptions) }}</span>
                </div>
                <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl">
                  <span class="text-amber-800 text-[11px] block font-bold">Sanksi Edukatif Siswa</span>
                  <span class="text-xs font-bold text-amber-950 block mt-1 leading-snug">{{ $pengaturan->sanksi_keterlambatan ?? 'Skorsing Pinjam Sementara & Tugas Literasi' }}</span>
                </div>
              </div>
            </div>

            <!-- Kartu Info Sekolah -->
            <div class="bg-sky-700 p-5 rounded-xl text-white space-y-2.5">
              <div class="flex items-center gap-2 font-bold text-xs text-amber-300">
                <i data-lucide="school" class="w-4 h-4"></i>
                <span>Identitas Penanggung Jawab</span>
              </div>
              <div class="text-xs space-y-1">
                <p class="font-extrabold text-sm">{{ $pengaturan->kepala_perpustakaan ?? 'Jarwoto, S.Pd.' }}</p>
                <p class="text-sky-200 font-mono text-[11px]">NIP: {{ $pengaturan->nip_kepala ?? '-' }}</p>
                <p class="text-[11px] text-sky-100 pt-1 border-t border-white/20">Jam Layanan: {{ $pengaturan->jam_layanan ?? '07.00 - 15.30 WIB' }}</p>
              </div>
            </div>
          </div>
        </div>
      </section>

