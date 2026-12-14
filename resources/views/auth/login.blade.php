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
    :is(a, button, input):focus-visible { outline: 2px solid #0369a1; outline-offset: 2px; }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { transition: none !important; animation: none !important; }
    }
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
    <main class="flex items-center justify-center p-4 sm:p-10 bg-slate-50 lg:bg-white">
      <div class="w-full max-w-md bg-white lg:bg-transparent p-5 sm:p-6 lg:p-0 rounded-2xl border border-slate-200 lg:border-0">

        <!-- Logo (tampil di layar kecil) -->
        <div class="flex items-center gap-3 mb-5 lg:hidden">
          <div class="w-11 h-11 rounded-xl bg-sky-700 text-white flex items-center justify-center flex-shrink-0">
            <i data-lucide="library-big" class="w-6 h-6" aria-hidden="true"></i>
          </div>
          <div class="leading-tight">
            <p class="font-extrabold text-slate-900">Perpustakaan Digital</p>
            <p class="text-xs text-slate-600 font-medium">SMK Negeri 1 Metro</p>
          </div>
        </div>

        <h2 class="text-[22px] sm:text-3xl font-extrabold tracking-tight text-slate-900">Masuk ke Perpustakaan</h2>
        <p class="mt-1 text-sm text-slate-600">Pilih peran akun Anda lalu masukkan kata sandi.</p>

        <!-- Tab Switcher Role (Petugas vs Siswa) -->
        <div class="mt-5 grid grid-cols-2 gap-1 bg-slate-100 p-1 rounded-xl border border-slate-200">
          <button type="button" id="tab-btn-petugas" class="min-h-[44px] rounded-lg font-bold text-sm flex items-center justify-center gap-2 bg-sky-700 text-white transition-colors cursor-pointer">
            <i data-lucide="shield" class="w-4 h-4 pointer-events-none" aria-hidden="true"></i>
            <span class="pointer-events-none">Petugas</span>
          </button>
          <button type="button" id="tab-btn-siswa" class="min-h-[44px] rounded-lg font-bold text-sm flex items-center justify-center gap-2 text-slate-700 hover:text-sky-700 transition-colors cursor-pointer">
            <i data-lucide="graduation-cap" class="w-4 h-4 pointer-events-none" aria-hidden="true"></i>
            <span class="pointer-events-none">Siswa</span>
          </button>
        </div>

        <!-- Alert Error -->
        @if($errors->has('login_error'))
        <div class="mt-4 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold rounded-xl flex items-center gap-2.5">
          <i data-lucide="alert-circle" class="w-4 h-4 text-rose-700 flex-shrink-0" aria-hidden="true"></i>
          <span>{{ $errors->first('login_error') }}</span>
        </div>
        @endif

        <!-- Alert Success (misal baru logout) -->
        @if(session('success'))
        <div class="mt-4 p-3.5 bg-sky-50 border border-sky-200 text-sky-900 text-sm font-semibold rounded-xl flex items-center gap-2.5">
          <i data-lucide="check-circle" class="w-4 h-4 text-sky-700 flex-shrink-0" aria-hidden="true"></i>
          <span>{{ session('success') }}</span>
        </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login.post') }}" method="POST" class="mt-5 space-y-4">
          @csrf
          <input type="hidden" name="login_type" id="login_type_input" value="{{ old('login_type', 'petugas') }}">

          <!-- Field 1: Username Petugas -->
          <div id="field-petugas" class="space-y-1.5">
            <label for="input-username" class="block font-semibold text-sm text-slate-800">Username Petugas</label>
            <div class="relative">
              <i data-lucide="user" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500" aria-hidden="true"></i>
              <input type="text" name="username" id="input-username" value="{{ old('username', app()->environment('local') ? 'adminperpus' : '') }}" placeholder="Masukkan username" class="w-full min-h-[46px] pl-10 pr-4 text-base sm:text-sm rounded-xl border border-slate-300 bg-white focus:outline-none focus:border-sky-700 transition-colors" />
            </div>
          </div>

          <!-- Field 1b: Nama siswa -->
          <div id="field-siswa" class="space-y-1.5 hidden">
            <label for="input-siswa-user" class="block font-semibold text-sm text-slate-800">Nama Lengkap Siswa</label>
            <div class="relative">
              <i data-lucide="user" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500" aria-hidden="true"></i>
              <input type="text" name="username_siswa" id="input-siswa-user" value="{{ old('username_siswa', app()->environment('local') ? 'Budi Santoso' : '') }}" placeholder="Ketik nama lengkap siswa" class="w-full min-h-[46px] pl-10 pr-4 text-base sm:text-sm rounded-xl border border-slate-300 bg-white focus:outline-none focus:border-sky-700 transition-colors" />
            </div>
            <p class="text-xs text-slate-600">Gunakan nama lengkap Anda sebagai username.</p>
          </div>

          <!-- Field 2: Password -->
          <div class="space-y-1.5">
            <div class="flex items-center justify-between">
              <label for="input-password" class="block font-semibold text-sm text-slate-800" id="label-password">Password</label>
              <button type="button" id="hint-password" class="min-h-[44px] inline-flex items-center px-1 text-xs text-sky-700 font-semibold hover:underline" onclick="togglePasswordVisibility()">Lihat password</button>
            </div>
            <div class="relative">
              <i data-lucide="lock" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500" aria-hidden="true"></i>
              <input type="password" name="password" id="input-password" value="{{ app()->environment('local') ? 'admin123' : '' }}" placeholder="••••••••" required class="w-full min-h-[46px] pl-10 pr-12 text-base sm:text-sm rounded-xl border border-slate-300 bg-white focus:outline-none focus:border-sky-700 transition-colors" />
              <button type="button" onclick="togglePasswordVisibility()" class="absolute right-0.5 top-1/2 -translate-y-1/2 min-w-[44px] min-h-[44px] flex items-center justify-center text-slate-600 hover:text-slate-900" aria-label="Tampilkan password">
                <i data-lucide="eye" id="eye-icon" class="w-4 h-4" aria-hidden="true"></i>
              </button>
            </div>
            @if(app()->environment('local'))
            <p id="password-demo-hint" class="text-xs text-slate-600">Mode lokal. Petugas: <code class="text-sky-700 font-semibold">admin123</code> &middot; Siswa: <code class="text-sky-700 font-semibold">1234567</code></p>
            @endif
          </div>

          <!-- Tombol Masuk -->
          <button type="submit" class="w-full min-h-[48px] bg-sky-700 hover:bg-sky-800 text-white font-bold text-sm rounded-xl transition-colors flex items-center justify-center gap-2">
            <i data-lucide="log-in" class="w-4 h-4" aria-hidden="true"></i>
            <span id="btn-submit-text">Masuk sebagai Petugas Perpustakaan</span>
          </button>
        </form>

        <!-- Footer Info -->
        <div class="mt-6 p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-center text-xs text-slate-600">
          <p>Lupa kata sandi atau belum terdaftar?</p>
          <p class="text-sky-700 font-bold mt-0.5">Kunjungi Ruang Perpustakaan Lantai 1 SMKN 1 Metro</p>
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
          <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-sky-700 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
            <span>Peminjaman Cepat</span>
          </a>
          <div class="flex items-center gap-3">
            <a href="{{ route('pengunjung.index') }}" class="min-h-[44px] inline-flex items-center text-sm font-semibold text-sky-700 hover:underline">Absen Pengunjung</a>
            <a href="{{ route('profil.perpustakaan') }}" class="min-h-[44px] inline-flex items-center text-sm font-semibold text-sky-700 hover:underline">Profil</a>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- Script Login Switcher -->
  <script>
    const IS_LOCAL = @json(app()->environment('local'));
    const TAB_ON  = 'min-h-[44px] rounded-lg font-bold text-sm flex items-center justify-center gap-2 bg-sky-700 text-white transition-colors cursor-pointer';
    const TAB_OFF = 'min-h-[44px] rounded-lg font-bold text-sm flex items-center justify-center gap-2 text-slate-700 hover:text-sky-700 transition-colors cursor-pointer';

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




