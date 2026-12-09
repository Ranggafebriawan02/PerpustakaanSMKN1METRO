<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Peminjaman Buku Jam Pelajaran - SMKN 1 Metro</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <script>
    tailwind.config = {
      theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] } } }
    }
  </script>
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #bae6fd; border-radius: 4px; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { scrollbar-width: none; }
    @keyframes  { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    . { animation:  .5s ease-out both; }
    . { animation:  .5s .12s ease-out both; }
    .book-card { transition: transform .25s ease, box-shadow .25s ease; }
    .book-card:hover { transform: translateY(-6px); box-shadow: 0 18px 30px -12px rgba(6,78,59,.35); }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen lg:h-screen lg:overflow-hidden flex flex-col">

  <!-- Dekorasi latar + Foto Sekolah -->
  <div class="pointer-events-none fixed inset-0 overflow-hidden -z-0">
    <img src="{{ asset('images/sekolah.jpg') }}" alt="SMKN 1 Metro" class="w-full h-full object-cover object-center opacity-75" />
    <div class="absolute inset-0 bg-gradient-to-b from-slate-900/60 via-slate-900/45 to-slate-50/90"></div>
  </div>

  <!-- ================= NAVBAR ================= -->
  <header class="relative z-20 flex-shrink-0">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-xl bg-sky-600 text-white flex items-center justify-center shadow-lg shadow-sky-600/30">
          <i data-lucide="library-big" class="w-6 h-6"></i>
        </div>
        <div class="leading-tight">
          <p class="font-extrabold text-white tracking-tight drop-shadow-sm">Perpustakaan Digital</p>
          <p class="text-xs text-sky-200 font-medium drop-shadow-sm">SMK Negeri 1 Metro</p>
        </div>
      </div>
    </div>
  </header>

  <main class="relative z-10 flex-1 w-full max-w-7xl mx-auto px-5 sm:px-8 py-3 grid lg:grid-cols-[1.15fr_1fr] gap-8 xl:gap-12 items-center lg:overflow-hidden">

    <!-- ================= KIRI: HERO + REKOMENDASI ================= -->
    <section class=" min-w-0">
      <span class="inline-flex items-center gap-2 text-xs font-bold text-sky-100 bg-sky-900/60  px-3 py-1 rounded-full border border-sky-400/30">
        <i data-lucide="clock" class="w-3.5 h-3.5"></i> Khusus jam pelajaran
      </span>
      <h1 class="mt-3 text-3xl xl:text-4xl font-extrabold tracking-tight text-white leading-[1.1] drop-shadow-md">
        Selamat datang di<br>
        <span class="text-sky-300">Perpustakaan</span> SMKN 1 Metro
      </h1>
      <p class="mt-2.5 text-sm text-slate-100 max-w-xl leading-relaxed drop-shadow-sm">
        Pilih buku bacaan untuk kegiatan belajarmu, isi data singkat di samping, lalu ambil bukunya di perpustakaan. Kembalikan sebelum bel pulang sekolah.
      </p>

      <div class="mt-4 flex flex-wrap gap-2.5 text-xs">
        <div class="flex items-center gap-2.5 bg-white rounded-xl border border-slate-200 px-4 py-3 shadow-sm">
          <span class="w-9 h-9 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center"><i data-lucide="search" class="w-4 h-4"></i></span>
          <span class="font-semibold text-slate-700">Cari buku</span>
        </div>
        <div class="flex items-center gap-2.5 bg-white rounded-xl border border-slate-200 px-4 py-3 shadow-sm">
          <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center"><i data-lucide="book-plus" class="w-4 h-4"></i></span>
          <span class="font-semibold text-slate-700">Pilih lebih dari 1</span>
        </div>
        <div class="flex items-center gap-2.5 bg-white rounded-xl border border-slate-200 px-4 py-3 shadow-sm">
          <span class="w-9 h-9 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center"><i data-lucide="check-check" class="w-4 h-4"></i></span>
          <span class="font-semibold text-slate-700">Konfirmasi</span>
        </div>
      </div>
    </section>

    <!-- ================= KANAN: FORM PEMINJAMAN ================= -->
    <section class=" min-w-0">
      <div class="bg-white rounded-3xl shadow-xl shadow-sky-900/10 border border-slate-100 p-5 sm:p-6 lg:max-h-[calc(100vh-5.5rem)] lg:overflow-y-auto">

        <div class="flex items-center justify-between gap-3 mb-5">
          <div class="flex items-center gap-3 min-w-0">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-sky-500 to-teal-600 text-white flex items-center justify-center shadow-lg shadow-sky-600/30 flex-shrink-0">
              <i data-lucide="book-open" class="w-5 h-5"></i>
            </div>
            <div class="min-w-0">
              <h2 id="card-form-title" class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight truncate">Form Peminjaman Buku</h2>
              <p id="card-form-subtitle" class="text-xs text-slate-500 truncate">Isi data untuk meminjam buku saat kegiatan belajar</p>
            </div>
          </div>
          @if(session('user_type') === 'petugas')
            <a href="{{ route('perpus.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-700 bg-sky-50 hover:bg-sky-100 px-3 py-2 rounded-xl border border-sky-200 transition-colors flex-shrink-0">
              <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
              <span>Dashboard</span>
            </a>
          @else
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-700 bg-sky-50 hover:bg-sky-100 px-3 py-2 rounded-xl border border-sky-200 transition-colors flex-shrink-0">
              <i data-lucide="log-in" class="w-3.5 h-3.5"></i>
              <span>Login</span>
            </a>
          @endif
        </div>

        <!-- Tab Switcher: Pinjam Buku / Kembalikan Buku -->
        <div class="grid grid-cols-2 gap-1.5 p-1 bg-slate-100 rounded-xl mb-5 border border-slate-200/80">
          <button type="button" id="tab-btn-pinjam" onclick="switchQuickTab('pinjam')" class="py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5 bg-sky-600 text-white shadow-sm">
            <i data-lucide="book-plus" class="w-4 h-4"></i>
            <span>Pinjam Buku</span>
          </button>
          <button type="button" id="tab-btn-kembali" onclick="switchQuickTab('kembali')" class="py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5 text-slate-600 hover:text-slate-900">
            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
            <span>Kembalikan Buku</span>
            @if(isset($pinjamanAktif) && $pinjamanAktif->count() > 0)
              <span id="badge-count-aktif" class="px-1.5 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800">{{ $pinjamanAktif->count() }}</span>
            @endif
          </button>
        </div>

        <!-- Alert Notifikasi Flash -->
        @if(session('success'))
        <div class="mb-5 p-3.5 bg-sky-50 border border-sky-200 text-sky-800 text-sm font-semibold rounded-xl flex items-center gap-2.5">
          <div class="w-6 h-6 rounded-full bg-sky-500 text-white flex items-center justify-center flex-shrink-0">
            <i data-lucide="check" class="w-4 h-4"></i>
          </div>
          <span>{{ session('success') }}</span>
        </div>
        @endif

        @if($errors->any())
        <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold rounded-xl space-y-1">
          @foreach($errors->all() as $err)
            <div class="flex items-center gap-1.5"><i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i> {{ $err }}</div>
          @endforeach
        </div>
        @endif

        <!-- FORMULIR PEMINJAMAN (Nama, Kelas, & Buku) -->
        <form action="{{ route('pinjam.cepat.store') }}" method="POST" id="form-pure-pinjam" class="space-y-5">
          @csrf

          <!-- 1. Nama siswa + autocomplete -->
          <div class="space-y-1.5 relative">
            <div class="flex items-center justify-between">
              <label for="input-nama-siswa" class="block font-semibold text-sm text-slate-700">Nama Lengkap Siswa <span class="text-rose-500">*</span></label>
              <span class="text-[11px] text-sky-700 font-semibold">Tersambung ke akun siswa</span>
            </div>
            <div class="relative">
              <i data-lucide="user" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
              <input type="text" name="nama_siswa" id="input-nama-siswa" required oninput="filterSiswaDropdown(this.value)" onfocus="filterSiswaDropdown(this.value)" placeholder="Ketik nama lengkap siswa..." value="{{ old('nama_siswa') }}" autocomplete="off" class="w-full pl-11 pr-4 py-3 text-sm rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-4 focus:ring-sky-500/15 focus:border-sky-500 transition" />

              <!-- Dropdown Autocomplete Siswa -->
              <div id="siswa-autocomplete-dropdown" class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-sm z-40 max-h-52 overflow-y-auto divide-y divide-slate-100">
                @if(isset($siswaList))
                  @foreach($siswaList as $s)
                    <button type="button" onclick="pilihSiswaDariDaftar('{{ addslashes($s->nama_lengkap) }}', '{{ addslashes($s->kelas_jabatan) }}')" class="siswa-opt-item w-full text-left px-4 py-2.5 hover:bg-sky-50 transition-colors flex items-center justify-between gap-2" data-nama="{{ strtolower($s->nama_lengkap) }}" data-kelas="{{ strtolower($s->kelas_jabatan) }}">
                      <span class="font-semibold text-sm text-slate-800">{{ $s->nama_lengkap }}</span>
                      <span class="text-[11px] font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-md border border-sky-200">{{ $s->kelas_jabatan }}</span>
                    </button>
                  @endforeach
                @endif
              </div>
            </div>
            <p class="text-[11px] text-slate-400 leading-relaxed">Jika nama belum terdaftar, akun dibuat otomatis dengan username <strong class="text-slate-600">nama siswa</strong> dan password bawaan sekolah.</p>
          </div>

          <!-- 2. Kelas / Jurusan -->
          <div class="space-y-1.5">
            <div class="flex items-center justify-between">
              <label for="select-kelas-siswa" class="block font-semibold text-sm text-slate-700">Kelas / Jurusan <span class="text-rose-500">*</span></label>
              <span id="badge-kelas-auto" class="hidden text-[11px] text-sky-700 bg-sky-50 px-2 py-0.5 rounded-full font-bold border border-sky-200">✓ Terisi otomatis</span>
            </div>
            <div class="relative">
              <i data-lucide="graduation-cap" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
              <select name="kelas" id="select-kelas-siswa" required class="w-full pl-11 pr-10 py-3 text-sm rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-4 focus:ring-sky-500/15 focus:border-sky-500 transition appearance-none cursor-pointer">
                <option value="">-- Pilih Kelas Anda --</option>
                <optgroup label="Akuntansi dan Keuangan Lembaga (AKL)">
                  <option value="X AKL 1">X AKL 1</option>
                  <option value="X AKL 2">X AKL 2</option>
                  <option value="XI AKL 1">XI AKL 1</option>
                  <option value="XI AKL 2">XI AKL 2</option>
                  <option value="XII AKL 1">XII AKL 1</option>
                  <option value="XII AKL 2">XII AKL 2</option>
                </optgroup>
                <optgroup label="Bisnis Daring dan Pemasaran (BDP)">
                  <option value="X BDP 1">X BDP 1</option>
                  <option value="XI BDP 1">XI BDP 1</option>
                  <option value="XII BDP 1">XII BDP 1</option>
                </optgroup>
                <optgroup label="Otomatisasi & Tata Kelola Perkantoran (OTKP)">
                  <option value="X OTKP 1">X OTKP 1</option>
                  <option value="XI OTKP 1">XI OTKP 1</option>
                  <option value="XII OTKP 1">XII OTKP 1</option>
                </optgroup>
                <optgroup label="Perhotelan (HTL)">
                  <option value="X HTL 1">X HTL 1</option>
                  <option value="XI HTL 1">XI HTL 1</option>
                  <option value="XII HTL 1">XII HTL 1</option>
                </optgroup>
                <optgroup label="Tata Boga (TBG)">
                  <option value="X TBG 1">X TBG 1</option>
                  <option value="XI TBG 1">XI TBG 1</option>
                  <option value="XII TBG 1">XII TBG 1</option>
                </optgroup>
                <optgroup label="Usaha Perjalanan Wisata (UPW)">
                  <option value="X UPW 1">X UPW 1</option>
                  <option value="XI UPW 1">XI UPW 1</option>
                  <option value="XII UPW 1">XII UPW 1</option>
                </optgroup>
              </select>
              <i data-lucide="chevron-down" class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
            </div>
          </div>

          <!-- 3. Pilih buku (bisa lebih dari 1) -->
          <div class="space-y-2 relative">
            <div class="flex items-center justify-between">
              <label for="buku-search-input" class="block font-semibold text-sm text-slate-700">Buku yang Dipinjam <span class="text-rose-500">*</span></label>
              <span id="selected-count-badge" class="text-[11px] text-sky-700 font-bold bg-sky-50 px-2 py-0.5 rounded-full border border-sky-200">Bisa lebih dari 1 buku</span>
            </div>

            <div id="hidden-buku-inputs"></div>

            <div class="relative flex items-center">
              <i data-lucide="search" class="w-4 h-4 absolute left-4 text-slate-400 pointer-events-none"></i>
              <input type="text" id="buku-search-input" oninput="onPureBukuSearch()" onfocus="showBukuDropdown()" placeholder="Cari judul atau penulis..." autocomplete="off" class="w-full pl-11 pr-11 py-3 text-sm rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-4 focus:ring-sky-500/15 focus:border-sky-500 transition" />
              <button type="button" onclick="toggleBukuDropdown()" title="Pilih dari daftar buku" class="absolute right-2.5 p-1.5 text-slate-400 hover:text-sky-700 hover:bg-sky-50 rounded-lg transition-colors">
                <i data-lucide="chevron-down" id="arrow-icon" class="w-4 h-4"></i>
              </button>
            </div>

            <div id="pure-search-spinner" class="hidden text-center py-2 text-sky-600 text-xs font-semibold">
              <i data-lucide="loader-2" class="w-4 h-4 inline animate-spin mr-1"></i> Mencari koleksi buku...
            </div>

            <div id="buku-dropdown-list" class="hidden absolute left-0 right-0 top-[4.1rem] bg-white border border-slate-200 rounded-xl shadow-sm max-h-64 overflow-y-auto z-30 divide-y divide-slate-100"></div>

            <div id="selected-books-container" class="space-y-2 pt-1"></div>

            <div id="empty-buku-notice" class="p-4 bg-slate-50 border border-dashed border-slate-300 rounded-xl text-center text-xs text-slate-400">
              Belum ada buku yang dipilih. Cari atau klik sampul buku di samping.
            </div>
          </div>

          <!-- Aturan jam pelajaran -->
          <!-- <div class="p-3.5 bg-amber-50 border border-amber-200 rounded-xl flex items-start gap-3 text-xs text-amber-900">
            <i data-lucide="clock" class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5"></i>
            <div>
              <strong class="font-bold">Aturan Jam Pelajaran</strong>
              <p class="text-amber-800 mt-0.5 leading-relaxed">Buku hanya digunakan saat jam pelajaran dan wajib dikembalikan ke perpustakaan sebelum bel pulang sekolah.</p>
            </div>
          </div> -->

          <button type="submit" id="btn-submit-pinjam" class="w-full py-3.5 bg-sky-600 hover:bg-sky-700 active:scale-[.99] text-white font-bold text-sm rounded-xl shadow-lg shadow-sky-600/25 transition-all flex items-center justify-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4"></i>
            <span>Konfirmasi Pinjam Buku Sekarang</span>
          </button>
        </form>

        <!-- PANEL PENGEMBALIAN CEPAT -->
        <div id="panel-kembali-cepat" class="hidden space-y-4">
          <div class="relative">
            <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" id="search-kembali-cepat" oninput="filterKembaliCepat(this.value)" placeholder="Cari nama siswa, kelas, atau kode..." class="w-full pl-10 pr-4 py-2.5 text-xs rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-4 focus:ring-sky-500/15 focus:border-sky-500 transition" />
          </div>

          <div class="space-y-2.5 max-h-96 overflow-y-auto pr-1" id="list-kembali-cepat">
            @forelse($pinjamanAktif ?? [] as $trx)
              @php
                $firstBook = $trx->detailTransaksi->first()->buku ?? null;
                $extraCount = max(0, $trx->detailTransaksi->count() - 1);
                $namaSiswa = $trx->anggota->nama_lengkap ?? 'Siswa';
                $kelasSiswa = $trx->anggota->kelas_jabatan ?? '-';
              @endphp
              <div class="kembali-item p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-white hover:border-sky-200 transition flex items-center justify-between gap-3" data-search="{{ strtolower($namaSiswa . ' ' . $kelasSiswa . ' ' . $trx->kode_transaksi . ' ' . ($firstBook->judul_buku ?? '')) }}">
                <div class="min-w-0 flex-1">
                  <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-bold text-xs text-slate-900 truncate">{{ $namaSiswa }}</span>
                    <span class="text-[10px] font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-100">{{ $kelasSiswa }}</span>
                  </div>
                  <p class="text-xs text-slate-600 font-medium truncate mt-0.5">
                    {{ $firstBook->judul_buku ?? 'Buku dipinjam' }}
                    @if($extraCount > 0)
                      <span class="text-sky-700 font-bold">(+{{ $extraCount }} buku lainnya)</span>
                    @endif
                  </p>
                  <p class="text-[10px] text-slate-400 font-mono mt-0.5">{{ $trx->kode_transaksi }} &bull; {{ date('d/m/Y', strtotime($trx->tanggal_pinjam)) }}</p>
                </div>
                <form action="{{ route('perpus.transaksi.kembali', $trx->id_transaksi) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian buku atas nama {{ addslashes($namaSiswa) }}?')">
                  @csrf
                  <button type="submit" class="px-3 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-1.5 flex-shrink-0">
                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                    <span>Kembalikan</span>
                  </button>
                </form>
              </div>
            @empty
              <div class="p-8 text-center text-slate-400 text-xs italic border border-dashed border-slate-200 rounded-xl">
                Tidak ada buku yang sedang dipinjam saat ini.
              </div>
            @endforelse
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- JAVASCRIPT AJAX SEARCH & SELECTOR BUKU -->
  <script>
    let pureSearchTimeout = null;
    let allBooksCache = [];
    let selectedBooksList = []; // Array koleksi buku yang dipinjam

    document.addEventListener('DOMContentLoaded', () => {
      lucide.createIcons();
      fetchAllBooks();
      updateSelectedBooksUI();
    });

    function switchQuickTab(tab) {
      const formPinjam = document.getElementById('form-pure-pinjam');
      const panelKembali = document.getElementById('panel-kembali-cepat');
      const btnPinjam = document.getElementById('tab-btn-pinjam');
      const btnKembali = document.getElementById('tab-btn-kembali');
      const titleEl = document.getElementById('card-form-title');
      const subEl = document.getElementById('card-form-subtitle');

      if (tab === 'pinjam') {
        formPinjam.classList.remove('hidden');
        panelKembali.classList.add('hidden');
        btnPinjam.className = 'py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5 bg-sky-600 text-white shadow-sm';
        btnKembali.className = 'py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5 text-slate-600 hover:text-slate-900';
        if (titleEl) titleEl.innerText = 'Form Peminjaman Buku';
        if (subEl) subEl.innerText = 'Isi data untuk meminjam buku saat kegiatan belajar';
      } else {
        formPinjam.classList.add('hidden');
        panelKembali.classList.remove('hidden');
        btnKembali.className = 'py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5 bg-sky-600 text-white shadow-sm';
        btnPinjam.className = 'py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5 text-slate-600 hover:text-slate-900';
        if (titleEl) titleEl.innerText = 'Form Pengembalian Buku';
        if (subEl) subEl.innerText = 'Cari nama siswa lalu klik Kembalikan untuk menyelesaikan pinjaman';
      }
      lucide.createIcons();
    }

    function filterKembaliCepat(keyword) {
      const q = (keyword || '').toLowerCase().trim();
      document.querySelectorAll('.kembali-item').forEach(item => {
        const text = item.getAttribute('data-search') || '';
        item.style.display = (!q || text.includes(q)) ? 'flex' : 'none';
      });
    }

    // Custom Autocomplete Siswa & Auto-fill Kelas
    function filterSiswaDropdown(keyword) {
      const dropdown = document.getElementById('siswa-autocomplete-dropdown');
      if (!dropdown) return;
      const q = (keyword || '').toLowerCase().trim();
      const items = dropdown.querySelectorAll('.siswa-opt-item');
      let visibleCount = 0;

      items.forEach(item => {
        const nama = item.getAttribute('data-nama') || '';
        const kelas = item.getAttribute('data-kelas') || '';
        if (!q || nama.includes(q) || kelas.includes(q)) {
          item.style.display = 'flex';
          visibleCount++;
        } else {
          item.style.display = 'none';
        }
      });

      if (visibleCount > 0 && q.length > 0) {
        dropdown.classList.remove('hidden');
      } else {
        dropdown.classList.add('hidden');
      }
    }

    function pilihSiswaDariDaftar(nama, kelas) {
      const inputNama = document.getElementById('input-nama-siswa');
      const selectKelas = document.getElementById('select-kelas-siswa');
      const dropdown = document.getElementById('siswa-autocomplete-dropdown');
      const badgeAuto = document.getElementById('badge-kelas-auto');

      if (inputNama) inputNama.value = nama;
      if (dropdown) dropdown.classList.add('hidden');

      if (selectKelas && kelas) {
        let found = false;
        for (let opt of selectKelas.options) {
          if (opt.value.toLowerCase() === kelas.toLowerCase()) {
            selectKelas.value = opt.value;
            found = true;
            break;
          }
        }
        if (!found) {
          const newOpt = document.createElement('option');
          newOpt.value = kelas;
          newOpt.text = kelas;
          selectKelas.add(newOpt);
          selectKelas.value = kelas;
        }
        if (badgeAuto) badgeAuto.classList.remove('hidden');
      }
    }

    document.addEventListener('click', (e) => {
      const inputNama = document.getElementById('input-nama-siswa');
      const dropdown = document.getElementById('siswa-autocomplete-dropdown');
      if (dropdown && inputNama && !inputNama.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.classList.add('hidden');
      }
    });

    // Ambil daftar buku untuk dropdown selector
    function fetchAllBooks() {
      fetch('/perpus/buku/search-ajax?status=Tersedia', {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
      .then(res => res.json())
      .then(data => {
        if (data.status === 'success') {
          allBooksCache = data.data;
          renderRekomendasi();
        }
      })
      .catch(() => renderRekomendasi());
    }

    // Kartu sampul "Rekomendasi Buku" (klik = tambah ke daftar pinjam)
    function renderRekomendasi() {
      const wrap = document.getElementById('rekomendasi-buku');
      if (!wrap) return;
      if (!allBooksCache || allBooksCache.length === 0) {
        wrap.innerHTML = '<div class="text-sm text-slate-400 py-6">Belum ada buku yang tersedia.</div>';
        return;
      }
      const tones = ['from-sky-900/90', 'from-teal-900/90', 'from-slate-900/90', 'from-amber-900/90'];
      wrap.innerHTML = allBooksCache.slice(0, 12).map((b, i) => {
        const cover = b.cover_img || 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400';
        return `
          <button type="button" onclick="addBukuByIndex(${i})" class="book-card snap-start relative w-36 sm:w-40 flex-shrink-0 aspect-[3/4.2] rounded-xl overflow-hidden bg-slate-200 text-left shadow-md focus:outline-none focus:ring-4 focus:ring-sky-500/30">
            <img src="${cover}" alt="" class="absolute inset-0 w-full h-full object-cover" loading="lazy" />
            <div class="absolute inset-0 bg-gradient-to-t ${tones[i % tones.length]} via-transparent to-transparent"></div>
            <span class="absolute top-2.5 left-2.5 text-[10px] font-bold px-2 py-0.5 rounded-full bg-white/90 text-sky-800 backdrop-blur">${b.kategori || 'Buku'}</span>
            <div class="absolute bottom-0 inset-x-0 p-3">
              <h4 class="text-white font-bold text-xs leading-snug line-clamp-2">${b.judul_buku}</h4>
              <p class="text-white/75 text-[10px] mt-0.5 line-clamp-1">${b.penulis || ''}</p>
            </div>
          </button>`;
      }).join('');
    }

    function addBukuByIndex(i) {
      const b = allBooksCache[i];
      if (b) addBukuToSelection(b);
    }

    // Pencarian Live AJAX
    function onPureBukuSearch() {
      clearTimeout(pureSearchTimeout);
      const q = document.getElementById('buku-search-input').value.trim();
      document.getElementById('pure-search-spinner').classList.remove('hidden');

      pureSearchTimeout = setTimeout(() => {
        fetch(`/perpus/buku/search-ajax?q=${encodeURIComponent(q)}&status=Tersedia`, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
          document.getElementById('pure-search-spinner').classList.add('hidden');
          if (data.status === 'success') {
            renderBukuDropdown(data.data);
          }
        })
        .catch(() => {
          document.getElementById('pure-search-spinner').classList.add('hidden');
        });
      }, 250);
    }

    // Tampilkan / Toggle Dropdown lewat Tanda Panah Kecil
    function toggleBukuDropdown() {
      const list = document.getElementById('buku-dropdown-list');
      if (list.classList.contains('hidden')) {
        renderBukuDropdown(allBooksCache);
        list.classList.remove('hidden');
      } else {
        list.classList.add('hidden');
      }
    }

    function showBukuDropdown() {
      const q = document.getElementById('buku-search-input').value.trim();
      if (q.length > 0) {
        onPureBukuSearch();
      } else {
        renderBukuDropdown(allBooksCache);
      }
      document.getElementById('buku-dropdown-list').classList.remove('hidden');
    }

    // Render Item Pilihan Buku
    function renderBukuDropdown(books) {
      const list = document.getElementById('buku-dropdown-list');
      if (!books || books.length === 0) {
        list.innerHTML = `<div class="p-4 text-center text-xs text-slate-400 font-medium">Buku tidak ditemukan atau stok sedang habis.</div>`;
        list.classList.remove('hidden');
        return;
      }

      list.innerHTML = books.map(b => {
        const cover = b.cover_img || 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400';
        const bJson = JSON.stringify(b).replace(/"/g, '&quot;');
        const isSelected = selectedBooksList.some(item => item.id_buku === b.id_buku);
        return `
          <div onclick="addBukuToSelection(${bJson})" class="p-3 hover:bg-sky-50/80 cursor-pointer transition-colors flex items-center justify-between gap-3 ${isSelected ? 'opacity-50 bg-sky-50/40' : ''}">
            <div class="flex items-center gap-3">
              <img src="${cover}" class="w-8 h-11 object-cover rounded shadow-sm border border-slate-200" alt="Cover" />
              <div>
                <h5 class="font-bold text-xs text-slate-900 leading-snug line-clamp-1">${b.judul_buku}</h5>
                <p class="text-[10px] text-slate-400">${b.penulis} • <span class="font-bold text-sky-700">${b.kategori}</span></p>
              </div>
            </div>
            <div class="text-right flex items-center gap-2">
              <span class="text-[10px] font-bold px-2 py-0.5 bg-sky-100 text-sky-800 rounded-full">Sisa: ${b.stok_tersedia}</span>
              ${isSelected ? '<span class="text-[10px] text-sky-600 font-bold">✓ Terpilih</span>' : '<span class="text-xs text-sky-600 font-bold">+ Pilih</span>'}
            </div>
          </div>
        `;
      }).join('');

      list.classList.remove('hidden');
      lucide.createIcons();
    }

    // Tambahkan Buku ke Daftar Peminjaman (Bisa lebih dari 1)
    function addBukuToSelection(buku) {
      // Cek apakah buku sudah ada di list
      if (selectedBooksList.some(b => b.id_buku === buku.id_buku)) {
        alert(`Buku "${buku.judul_buku}" sudah ada di daftar pinjam Anda.`);
        return;
      }

      selectedBooksList.push(buku);
      document.getElementById('buku-search-input').value = '';
      document.getElementById('buku-dropdown-list').classList.add('hidden');
      updateSelectedBooksUI();
    }

    // Hapus Buku dari Daftar
    function removeBukuFromSelection(id_buku) {
      selectedBooksList = selectedBooksList.filter(b => b.id_buku !== id_buku);
      updateSelectedBooksUI();
    }

    // Render Tampilan UI Buku-Buku Terpilih & Hidden Inputs
    function updateSelectedBooksUI() {
      const container = document.getElementById('selected-books-container');
      const inputsContainer = document.getElementById('hidden-buku-inputs');
      const emptyNotice = document.getElementById('empty-buku-notice');

      // Update hidden inputs form untuk request Laravel
      inputsContainer.innerHTML = selectedBooksList.map(b => `
        <input type="hidden" name="id_buku[]" value="${b.id_buku}">
      `).join('');

      const countBadge = document.getElementById('selected-count-badge');
      if (countBadge) {
        countBadge.textContent = selectedBooksList.length > 0
          ? selectedBooksList.length + ' buku dipilih'
          : 'Bisa lebih dari 1 buku';
      }

      if (selectedBooksList.length === 0) {
        container.innerHTML = '';
        emptyNotice.classList.remove('hidden');
      } else {
        emptyNotice.classList.add('hidden');
        container.innerHTML = selectedBooksList.map((b, index) => {
          const cover = b.cover_img || 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400';
          return `
            <div class="p-2.5 rounded-xl bg-sky-50 border border-sky-100 flex items-center justify-between gap-3 transition">
              <div class="flex items-center gap-3">
                <span class="w-5 h-5 rounded-full bg-sky-600 text-white font-extrabold text-[10px] flex items-center justify-center flex-shrink-0">${index + 1}</span>
                <img src="${cover}" class="w-9 h-12 object-cover rounded-lg shadow-sm border border-sky-200 flex-shrink-0" alt="Cover" />
                <div>
                  <h4 class="font-extrabold text-xs text-slate-900 leading-snug line-clamp-1">${b.judul_buku}</h4>
                  <p class="text-[11px] text-sky-700 font-medium">${b.penulis} • ${b.kategori}</p>
                  <span class="inline-block mt-0.5 px-2 py-0.2 rounded text-[9px] font-bold bg-sky-100 text-sky-800">Rak: ${b.lokasi_rak}</span>
                </div>
              </div>
              <button type="button" onclick="removeBukuFromSelection(${b.id_buku})" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-full hover:bg-rose-50 transition" title="Hapus buku ini">
                <i data-lucide="trash-2" class="w-4 h-4 text-rose-500"></i>
              </button>
            </div>
          `;
        }).join('');
      }

      lucide.createIcons();
    }

    // Validasi form saat submit
    document.getElementById('form-pure-pinjam').addEventListener('submit', function(e) {
      if (selectedBooksList.length === 0) {
        e.preventDefault();
        alert('Silakan pilih minimal 1 buku yang ingin dipinjam terlebih dahulu!');
        document.getElementById('buku-search-input').focus();
      }
    });

    // Tutup dropdown saat klik di luar
    document.addEventListener('click', (e) => {
      const container = document.getElementById('form-pure-pinjam');
      const list = document.getElementById('buku-dropdown-list');
      const input = document.getElementById('buku-search-input');
      const arrow = document.getElementById('arrow-icon');
      if (list && !list.contains(e.target) && e.target !== input && !e.target.closest('#arrow-icon')) {
        list.classList.add('hidden');
      }
    });
  </script>
</body>
</html>




