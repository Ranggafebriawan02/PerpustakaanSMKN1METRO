  <!-- MODAL DETAIL PEMINJAMAN LENGKAP -->
  <div id="modal-detail-peminjaman" class="hidden fixed inset-0 z-50 bg-black/60  flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-2xl w-full p-4 sm:p-6 shadow-sm relative max-h-[90vh] overflow-y-auto border border-slate-200/70 space-y-5">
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
        <span class="text-[11px] text-slate-400">SMKN 1 Metro â€¢ Sistem Perpustakaan</span>
        <button onclick="closeModalDetailPeminjaman()" class="px-5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
          Tutup Rincian
        </button>
      </div>
    </div>
  </div>

  <!-- MODAL DETAIL BUKU -->
  <div id="modal-detail-buku" class="hidden fixed inset-0 z-50 bg-black/60  flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-2xl w-full p-4 sm:p-6 shadow-sm relative max-h-[90vh] overflow-y-auto border border-slate-200/70">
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
            <span id="detail-bos-periode" class="text-[11px] text-amber-700 font-bold block mt-0.5">T.A 2024 â€¢ Tahap 1</span>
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
            <div><span class="text-slate-400 block text-[11px]">Klasifikasi DDC</span><span id="detail-ddc" class="font-mono font-bold text-slate-800">-</span></div>
            <div><span class="text-slate-400 block text-[11px]">ISBN</span><span id="detail-isbn" class="font-semibold text-slate-800">978xxx</span></div>
            <div><span class="text-slate-400 block text-[11px]">Jenis Koleksi</span><span id="detail-jenis" class="font-semibold text-slate-800">Buku Paket/Teks</span></div>
            <div><span class="text-slate-400 block text-[11px]">Penerbit</span><span id="detail-penerbit" class="font-semibold text-slate-800">Penerbit</span></div>
            <div><span class="text-slate-400 block text-[11px]">Tahun</span><span id="detail-tahun" class="font-bold text-slate-800">2021</span></div>
            <div><span class="text-slate-400 block text-[11px]">Lokasi Rak</span><span id="detail-rak" class="font-bold text-amber-800 bg-amber-100 px-2 py-0.5 rounded inline-block">R-01-A</span></div>
            <div><span class="text-slate-400 block text-[11px]">Stok Tersedia</span><span id="detail-stok" class="font-bold text-sky-700">7 Eksemplar</span></div>
          </div>
          <div>
            <h4 class="text-xs font-bold text-slate-800 mb-1">Deskripsi / Sinopsis</h4>
            <p id="detail-deskripsi" class="text-xs text-slate-600 leading-relaxed"></p>
          </div>
          <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2">
            <button type="button" onclick="openEditBukuModal()" class="min-h-[44px] px-4 bg-sky-700 hover:bg-sky-800 text-white rounded-xl text-xs sm:text-sm font-bold inline-flex items-center gap-1.5 transition-colors">
              <i data-lucide="pencil" class="w-4 h-4" aria-hidden="true"></i>
              <span>Edit Buku</span>
            </button>
            <form id="form-hapus-buku" method="POST" onsubmit="return confirm('Hapus buku ini dari katalog?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="min-h-[44px] px-4 bg-white border border-rose-300 text-rose-700 hover:bg-rose-50 rounded-xl text-xs sm:text-sm font-bold inline-flex items-center gap-1.5 transition-colors">
                <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
                <span>Hapus Buku</span>
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL TAMBAH BUKU (Lengkap dengan Pengadaan Dana BOS) -->
  <div id="modal-tambah-buku" class="hidden fixed inset-0 z-50 bg-black/60  flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-xl w-full p-4 sm:p-6 shadow-sm relative max-h-[90vh] overflow-y-auto space-y-4 border border-slate-200/70">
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
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block font-bold mb-1 text-slate-700">Kode Barcode *</label>
            <input type="text" name="kode_barcode" required placeholder="26.5046" class="w-full px-3 py-2 border rounded-xl font-mono" />
          </div>
          <div>
            <label class="block font-bold mb-1 text-slate-700">No. Klasifikasi DDC</label>
            <input type="text" name="no_klasifikasi" placeholder="657 / 005.1" class="w-full px-3 py-2 border rounded-xl font-mono" />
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
            <label class="block font-bold mb-1 text-slate-700">Jenis Koleksi</label>
            <select name="jenis_koleksi" class="w-full px-3 py-2 border rounded-xl bg-white font-medium">
              <option value="Buku Paket/Teks">Buku Paket/Teks</option>
              <option value="Non Fiksi">Non Fiksi</option>
              <option value="Referensi">Referensi</option>
              <option value="Fiksi">Fiksi</option>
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
                @foreach($tahunAnggaranOptions as $tahunAnggaran)
                  <option value="{{ $tahunAnggaran }}" {{ $loop->first ? 'selected' : '' }}>T.A {{ $tahunAnggaran }}</option>
                @endforeach
              </select>
              <p class="text-[10px] text-amber-700 mt-1">Diatur di menu Pengaturan Sistem.</p>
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
            <label class="block font-bold mb-1 text-slate-700">URL Gambar Cover <span class="font-normal text-slate-400">(opsional)</span></label>
            <input type="url" name="cover_img" placeholder="Kosongkan untuk sampul otomatis" class="w-full px-3 py-2 border rounded-xl" />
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

  <!-- MODAL EDIT BUKU -->
  <div id="modal-edit-buku" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-xl w-full p-4 sm:p-6 relative max-h-[90vh] overflow-y-auto space-y-4 border border-slate-200">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <div>
          <h3 class="font-bold text-base text-slate-900">Edit Data Buku</h3>
          <p class="text-xs text-slate-600">Perbarui informasi buku dan stok inventaris</p>
        </div>
        <button type="button" onclick="closeModalEditBuku()" aria-label="Tutup modal" class="min-w-[44px] min-h-[44px] flex items-center justify-center text-slate-500 hover:text-slate-800 rounded-xl">
          <i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i>
        </button>
      </div>

      <form id="form-edit-buku" method="POST" class="space-y-3.5 text-sm sm:text-xs">
        @csrf
        @method('PUT')
        <div>
          <label class="block font-bold mb-1 text-slate-700">Judul Buku *</label>
          <input type="text" name="judul_buku" id="edit-buku-judul" required class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block font-bold mb-1 text-slate-700">Kode Barcode *</label>
            <input type="text" name="kode_barcode" id="edit-buku-barcode" required class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl font-mono" />
          </div>
          <div>
            <label class="block font-bold mb-1 text-slate-700">No. Klasifikasi DDC</label>
            <input type="text" name="no_klasifikasi" id="edit-buku-ddc" placeholder="657 / 005.1" class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl font-mono" />
          </div>
          <div>
            <label class="block font-bold mb-1 text-slate-700">ISBN *</label>
            <input type="text" name="isbn" id="edit-buku-isbn" required class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl font-mono" />
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block font-bold mb-1 text-slate-700">Penulis *</label>
            <input type="text" name="penulis" id="edit-buku-penulis" required class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl" />
          </div>
          <div>
            <label class="block font-bold mb-1 text-slate-700">Penerbit *</label>
            <input type="text" name="penerbit" id="edit-buku-penerbit" required class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl" />
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block font-bold mb-1 text-slate-700">Tahun Terbit *</label>
            <input type="number" name="tahun_terbit" id="edit-buku-tahun" required class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl" />
          </div>
          <div>
            <label class="block font-bold mb-1 text-slate-700">Kategori / Jurusan *</label>
            <select name="kategori" id="edit-buku-kategori" class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl bg-white font-medium">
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
            <label class="block font-bold mb-1 text-slate-700">Jenis Koleksi</label>
            <select name="jenis_koleksi" id="edit-buku-jenis" class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl bg-white font-medium">
              <option value="Buku Paket/Teks">Buku Paket/Teks</option>
              <option value="Non Fiksi">Non Fiksi</option>
              <option value="Referensi">Referensi</option>
              <option value="Fiksi">Fiksi</option>
            </select>
          </div>
          <div>
            <label class="block font-bold mb-1 text-slate-700">Lokasi Rak *</label>
            <input type="text" name="lokasi_rak" id="edit-buku-rak" required class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl" />
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-bold mb-1 text-slate-700">Stok Tersedia *</label>
            <input type="number" name="stok_tersedia" id="edit-buku-stok-tersedia" required min="0" class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl font-bold text-sky-700" />
          </div>
          <div>
            <label class="block font-bold mb-1 text-slate-700">Stok Total *</label>
            <input type="number" name="stok_total" id="edit-buku-stok-total" required min="1" class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl font-bold text-slate-800" />
          </div>
        </div>
        <div>
          <label class="block font-bold mb-1 text-slate-700">URL Gambar Cover</label>
          <input type="url" name="cover_img" id="edit-buku-cover" class="w-full min-h-[44px] px-3 text-base sm:text-xs border border-slate-300 rounded-xl" />
        </div>
        <div>
          <label class="block font-bold mb-1 text-slate-700">Sinopsis / Ringkasan Buku</label>
          <textarea name="deskripsi" id="edit-buku-deskripsi" rows="2" class="w-full p-3 text-base sm:text-xs border border-slate-300 rounded-xl"></textarea>
        </div>
        <div class="pt-2 flex justify-end gap-2 border-t border-slate-100">
          <button type="button" onclick="closeModalEditBuku()" class="min-h-[44px] px-4 border border-slate-300 rounded-xl font-semibold text-slate-700">Batal</button>
          <button type="submit" class="min-h-[44px] px-5 bg-sky-700 hover:bg-sky-800 text-white rounded-xl font-bold transition-colors">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
  <div id="modal-tambah-anggota" class="hidden fixed inset-0 z-50 bg-black/60  flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-4 sm:p-6 shadow-sm relative max-h-[90vh] overflow-y-auto space-y-4 border border-sky-100">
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
    <div class="bg-white rounded-xl max-w-md w-full p-4 sm:p-6 shadow-sm relative max-h-[90vh] overflow-y-auto space-y-4 border border-slate-200/70">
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
    <div class="bg-white rounded-xl max-w-md w-full p-4 sm:p-6 shadow-sm relative max-h-[90vh] overflow-y-auto space-y-4 border border-slate-200/70">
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
    <div class="bg-white rounded-xl max-w-md w-full p-4 sm:p-6 shadow-sm relative max-h-[90vh] overflow-y-auto space-y-4 border border-slate-200/70">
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
