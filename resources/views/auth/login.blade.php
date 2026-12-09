<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Masuk - Perpustakaan SMKN 1 Metro</title>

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
      theme: {
        extend: {
          fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    @keyframes  { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
    . { animation:  6s ease-in-out infinite; }
    @keyframes  { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    . { animation:  .5s ease-out both; }
  </style>
</head>
<body class="bg-white text-slate-800 antialiased">

  <div class="min-h-screen grid lg:grid-cols-[1.05fr_1fr]">

    <!-- ================= PANEL KIRI: BRANDING (hanya layar besar) ================= -->
    <aside class="hidden lg:flex relative overflow-hidden bg-sky-950 text-white p-12 flex-col justify-between">
      <img src="{{ asset('images/sekolah.jpg') }}" alt="SMKN 1 Metro" class="absolute inset-0 w-full h-full object-cover object-center opacity-50" />
      <div class="absolute inset-0 bg-gradient-to-br from-sky-900/80 via-slate-900/70 to-sky-950/85"></div>

      <div class="relative flex items-center gap-3">
        <div class="w-11 h-11 rounded-xl bg-white/10 ring-1 ring-white/20 flex items-center justify-center">
          <i data-lucide="library-big" class="w-6 h-6 text-amber-300"></i>
        </div>
        <div class="leading-tight">
          <p class="font-extrabold tracking-tight">Perpustakaan Digital</p>
          <p class="text-xs text-sky-200/80 font-medium">SMK Negeri 1 Metro</p>
        </div>
      </div>

      <div class="relative max-w-md">
        <h1 class="text-4xl xl:text-5xl font-extrabold leading-[1.1] tracking-tight">
          Membaca membuka <span class="text-amber-300">dunia</span>.
        </h1>
        <p class="mt-4 text-sky-100/80 leading-relaxed">
          Cari koleksi, pinjam buku saat jam pelajaran, dan pantau pengembalian, semuanya dalam satu tempat.
        </p>
        <ul class="mt-8 space-y-3 text-sm text-sky-50/90">
          <li class="flex items-center gap-3"><span class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center"><i data-lucide="search" class="w-4 h-4 text-amber-300"></i></span>Pencarian koleksi langsung</li>
          <li class="flex items-center gap-3"><span class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center"><i data-lucide="clock" class="w-4 h-4 text-amber-300"></i></span>Peminjaman khusus jam pelajaran</li>
          <li class="flex items-center gap-3"><span class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center"><i data-lucide="id-card" class="w-4 h-4 text-amber-300"></i></span>Kartu anggota digital</li>
        </ul>
      </div>

      <!-- Ilustrasi tumpukan buku -->
      <svg class="relative  w-full max-w-sm -mb-4" viewBox="0 0 360 150" fill="none" aria-hidden="true">
        <ellipse cx="180" cy="138" rx="150" ry="9" fill="#022c22" opacity=".45"/>
        <rect x="40" y="104" width="230" height="30" rx="6" fill="#fbbf24"/>
        <rect x="40" y="104" width="230" height="8" rx="4" fill="#fde68a"/>
        <rect x="60" y="72" width="200" height="30" rx="6" fill="#34d399"/>
        <rect x="60" y="72" width="200" height="8" rx="4" fill="#a7f3d0"/>
        <rect x="80" y="40" width="170" height="30" rx="6" fill="#f8fafc"/>
        <rect x="80" y="40" width="170" height="8" rx="4" fill="#e2e8f0"/>
        <rect x="108" y="86" width="90" height="4" rx="2" fill="#065f46" opacity=".5"/>
        <rect x="120" y="118" width="110" height="4" rx="2" fill="#92400e" opacity=".5"/>
        <path d="M290 134V58a8 8 0 0 1 8-8h22a8 8 0 0 1 8 8v76z" fill="#0d9488"/>
        <path d="M303 50v-12" stroke="#5eead4" stroke-width="3" stroke-linecap="round"/>
        <circle cx="303" cy="32" r="8" fill="#fbbf24"/>
      </svg>
    </aside>

    <!-- ================= PANEL KANAN: FORM LOGIN ================= -->
    <main class="flex items-center justify-center p-6 sm:p-10 bg-gradient-to-b from-sky-50/60 to-white">
      <div class="w-full max-w-md ">

        <!-- Logo (tampil di layar kecil) -->
        <div class="flex items-center gap-3 mb-8 lg:hidden">
          <div class="w-11 h-11 rounded-xl bg-sky-600 text-white flex items-center justify-center shadow-lg shadow-sky-600/30">
            <i data-lucide="library-big" class="w-6 h-6"></i>
          </div>
          <div class="leading-tight">
            <p class="font-extrabold text-slate-900">Perpustakaan Digital</p>
            <p class="text-xs text-slate-500 font-medium">SMK Negeri 1 Metro</p>
          </div>
        </div>

        <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">Selamat datang kembali</h2>
        <p class="mt-1.5 text-sm text-slate-500">Silakan masuk sesuai dengan peran akun Anda.</p>

        <!-- Tab Switcher Role (Petugas vs Siswa) -->
        <div class="mt-7 flex items-center bg-slate-100 p-1.5 rounded-xl">
          <button type="button" id="tab-btn-petugas" class="flex-1 py-2.5 rounded-xl font-bold text-sm flex items-center justify-center gap-2 bg-white text-sky-700 shadow-sm ring-1 ring-sky-100 transition-all cursor-pointer">
            <i data-lucide="shield" class="w-4 h-4 pointer-events-none"></i>
            <span class="pointer-events-none">Petugas / Admin</span>
          </button>
          <button type="button" id="tab-btn-siswa" class="flex-1 py-2.5 rounded-xl font-bold text-sm flex items-center justify-center gap-2 text-slate-500 hover:text-sky-700 transition-all cursor-pointer">
            <i data-lucide="graduation-cap" class="w-4 h-4 pointer-events-none"></i>
            <span class="pointer-events-none">Siswa / Anggota</span>
          </button>
        </div>

        <!-- Alert Error -->
        @if($errors->has('login_error'))
        <div class="mt-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold rounded-xl flex items-center gap-2.5">
          <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 flex-shrink-0"></i>
          <span>{{ $errors->first('login_error') }}</span>
        </div>
        @endif

        <!-- Alert Success (misal baru logout) -->
        @if(session('success'))
        <div class="mt-5 p-3.5 bg-sky-50 border border-sky-200 text-sky-800 text-sm font-semibold rounded-xl flex items-center gap-2.5">
          <i data-lucide="check-circle" class="w-4 h-4 text-sky-600 flex-shrink-0"></i>
          <span>{{ session('success') }}</span>
        </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login.post') }}" method="POST" class="mt-6 space-y-5">
          @csrf
          <input type="hidden" name="login_type" id="login_type_input" value="{{ old('login_type', 'petugas') }}">

          <!-- Field 1: Username Petugas -->
          <div id="field-petugas" class="space-y-1.5">
            <label for="input-username" class="block font-semibold text-sm text-slate-700">Username Petugas</label>
            <div class="relative">
              <i data-lucide="user" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
              <input type="text" name="username" id="input-username" value="{{ old('username', app()->environment('local') ? 'adminperpus' : '') }}" placeholder="Masukkan username" class="w-full pl-11 pr-4 py-3 text-sm rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-4 focus:ring-sky-500/15 focus:border-sky-500 transition" />
            </div>
          </div>

          <!-- Field 1b: Nama siswa -->
          <div id="field-siswa" class="space-y-1.5 hidden">
            <label for="input-siswa-user" class="block font-semibold text-sm text-slate-700">Nama Lengkap Siswa</label>
            <div class="relative">
              <i data-lucide="user" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
              <input type="text" name="username_siswa" id="input-siswa-user" value="{{ old('username_siswa', app()->environment('local') ? 'Budi Santoso' : '') }}" placeholder="Ketik nama lengkap siswa" class="w-full pl-11 pr-4 py-3 text-sm rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-4 focus:ring-sky-500/15 focus:border-sky-500 transition" />
            </div>
            <p class="text-xs text-slate-400">Gunakan nama lengkap Anda sebagai username.</p>
          </div>

          <!-- Field 2: Password -->
          <div class="space-y-1.5">
            <div class="flex items-center justify-between">
              <label for="input-password" class="block font-semibold text-sm text-slate-700" id="label-password">Password</label>
              <button type="button" id="hint-password" class="text-xs text-sky-700 font-semibold hover:underline" onclick="togglePasswordVisibility()">Lihat password</button>
            </div>
            <div class="relative">
              <i data-lucide="lock" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
              <input type="password" name="password" id="input-password" value="{{ app()->environment('local') ? 'admin123' : '' }}" placeholder="••••••••" required class="w-full pl-11 pr-12 py-3 text-sm rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-4 focus:ring-sky-500/15 focus:border-sky-500 transition" />
              <button type="button" onclick="togglePasswordVisibility()" class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 text-slate-400 hover:text-slate-600" aria-label="Tampilkan password">
                <i data-lucide="eye" id="eye-icon" class="w-4 h-4"></i>
              </button>
            </div>
            @if(app()->environment('local'))
            <p id="password-demo-hint" class="text-xs text-slate-400">Mode lokal. Petugas: <code class="text-sky-700 font-semibold">admin123</code> &middot; Siswa: <code class="text-sky-700 font-semibold">1234567</code></p>
            @endif
          </div>

          <!-- Tombol Masuk -->
          <button type="submit" class="w-full py-3.5 bg-sky-600 hover:bg-sky-700 active:scale-[.99] text-white font-bold text-sm rounded-xl shadow-lg shadow-sky-600/25 hover:shadow-sky-600/35 transition-all flex items-center justify-center gap-2">
            <i data-lucide="log-in" class="w-4 h-4"></i>
            <span id="btn-submit-text">Masuk sebagai Petugas Perpustakaan</span>
          </button>
        </form>

        <!-- Footer Info -->
        <div class="mt-8 p-4 rounded-xl bg-slate-50 border border-slate-100 text-center text-xs text-slate-500">
          <p>Belum memiliki kartu anggota atau lupa kata sandi?</p>
          <p class="text-sky-700 font-bold mt-0.5">Kunjungi Ruang Perpustakaan Lantai 1 SMKN 1 Metro</p>
        </div>

        <a href="{{ route('home') }}" class="mt-6 inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-sky-700 transition-colors">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
          <span>Kembali ke Halaman Peminjaman Buku</span>
        </a>
      </div>
    </main>
  </div>

  <!-- Script Login Switcher -->
  <script>
    const IS_LOCAL = @json(app()->environment('local'));
    const TAB_ON  = 'flex-1 py-2.5 rounded-xl font-bold text-sm flex items-center justify-center gap-2 bg-white text-sky-700 shadow-sm ring-1 ring-sky-100 transition-all cursor-pointer';
    const TAB_OFF = 'flex-1 py-2.5 rounded-xl font-bold text-sm flex items-center justify-center gap-2 text-slate-500 hover:text-sky-700 transition-all cursor-pointer';

    function switchLoginType(type) {
      const typeInput = document.getElementById('login_type_input');
      if (typeInput) typeInput.value = type;

      const tabPetugas = document.getElementById('tab-btn-petugas');
      const tabSiswa = document.getElementById('tab-btn-siswa');
      const fieldPetugas = document.getElementById('field-petugas');
      const fieldSiswa = document.getElementById('field-siswa');
      const btnSubmitText = document.getElementById('btn-submit-text');
      const passInput = document.getElementById('input-password');
      const labelPassword = document.getElementById('label-password');
      const demoHint = document.getElementById('password-demo-hint');

      if (type === 'petugas') {
        tabPetugas.className = TAB_ON;
        tabSiswa.className = TAB_OFF;
        fieldPetugas.classList.remove('hidden');
        fieldSiswa.classList.add('hidden');
        btnSubmitText.innerText = 'Masuk sebagai Petugas Perpustakaan';
        if (labelPassword) labelPassword.innerText = 'Password Petugas';
        if (passInput && IS_LOCAL) passInput.value = 'admin123';
      } else {
        tabSiswa.className = TAB_ON;
        tabPetugas.className = TAB_OFF;
        fieldSiswa.classList.remove('hidden');
        fieldPetugas.classList.add('hidden');
        btnSubmitText.innerText = 'Masuk sebagai Siswa';
        if (labelPassword) labelPassword.innerText = 'Password Siswa';
        if (passInput && IS_LOCAL) passInput.value = '1234567';
      }

      if (window.lucide) lucide.createIcons();
    }

    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) lucide.createIcons();

      document.getElementById('tab-btn-petugas')?.addEventListener('click', function (e) {
        e.preventDefault();
        switchLoginType('petugas');
      });
      document.getElementById('tab-btn-siswa')?.addEventListener('click', function (e) {
        e.preventDefault();
        switchLoginType('siswa');
      });

      const currentType = document.getElementById('login_type_input')?.value || 'petugas';
      switchLoginType(currentType);
    });

    function togglePasswordVisibility() {
      const passInput = document.getElementById('input-password');
      passInput.type = passInput.type === 'password' ? 'text' : 'password';
    }
  </script>
</body>
</html>




