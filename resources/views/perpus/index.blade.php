<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sistem Informasi Manajemen Perpustakaan - SMKN 1 Metro</title>
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>
  <!-- JsBarcode -->
  <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
          colors: {
            // Tema hijau zamrud + aksen amber
            brand: { 50:'#ecfdf5', 100:'#d1fae5', 200:'#a7f3d0', 500:'#10b981', 600:'#059669', 700:'#047857', 800:'#065f46', 900:'#064e3b' },
            accent: { amber:'#f59e0b', orange:'#f97316', sky:'#10b981' }
          }
        }
      }
    }
  </script>
  <style>
    html { font-size: 106.25%; } /* sedikit lebih besar agar teks nyaman dibaca */
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; -webkit-tap-highlight-color: transparent; }
    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }
    ::-webkit-scrollbar-thumb:hover { background: #34d399; }
    @keyframes tabIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
    .tab-page:not(.hidden) { animation: tabIn .3s ease-out both; }
    tbody tr { transition: background-color .15s ease; }
    #desktop-sidebar { transition: margin .3s ease, opacity .3s ease; }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { animation: none !important; transition: none !important; }
    }
    :is(a, button, input, select, textarea):focus-visible { outline: 2px solid #0369a1; outline-offset: 2px; }
    @media print {
      #desktop-sidebar, header, nav, .no-print { display: none !important; }
      body { background: #fff !important; height: auto !important; overflow: visible !important; }
      #tab-container { overflow: visible !important; padding: 0 !important; }
    }
    @media (max-width: 767px) {
      html { font-size: 100%; }
      .mobile-nav-spacer { height: calc(4.5rem + env(safe-area-inset-bottom)); }
    }
  </style>
</head>
<body class="text-slate-800 bg-slate-50 flex h-[100dvh] overflow-hidden">

  @php
    $tahunAnggaranOptions = (isset($pengaturan->tahun_anggaran_bos) && !empty($pengaturan->tahun_anggaran_bos))
      ? collect($pengaturan->tahun_anggaran_bos)->map(fn($tahun) => (string) $tahun)->sortDesc()->values()->all()
      : ['2026', '2025', '2024'];
  @endphp

  @include('perpus.partials.sidebar')

  <!-- ==================== MAIN CONTENT AREA ==================== -->
  <div class="flex-1 flex flex-col h-full overflow-hidden bg-slate-50">

    @include('perpus.partials.header')

    <!-- Dynamic Screens -->
    <main class="flex-1 overflow-y-auto p-4 md:p-6 pb-24 md:pb-6 relative" id="tab-container">

      @include('perpus.tabs.katalog')
      @include('perpus.tabs.anggota-dashboard')
      @include('perpus.tabs.petugas')
      @include('perpus.tabs.sirkulasi')
      @include('perpus.tabs.buku-hilang')
      @include('perpus.tabs.pengaturan')
      @include('perpus.tabs.kunjungan')

    </main>

    @include('perpus.partials.mobile-nav')
  </div>

  @include('perpus.partials.modals')

  @include('perpus.partials.scripts')
</body>
</html>
