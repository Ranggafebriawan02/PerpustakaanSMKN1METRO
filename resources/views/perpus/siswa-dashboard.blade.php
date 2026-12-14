<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Portal Siswa - Perpustakaan SMKN 1 Metro</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
  <style>
    :root { --biru:#0369a1; --biru-muda:#e0f2fe; --tinta:#0f172a; --abu:#475569; --garis:#e2e8f0; --latar:#f8fafc; --hijau:#059669; --hijau-muda:#ecfdf5; }
    * { box-sizing:border-box; margin:0; padding:0; }
    body { font-family:'Plus Jakarta Sans',system-ui,sans-serif; background:var(--latar); color:var(--tinta); font-size:14px; line-height:1.45; }
    a { color:inherit; text-decoration:none; }
    button,input { font:inherit; color:inherit; }
    button, a[href], input[type="checkbox"], label.saklar, label.avatar-wrap, .buku { cursor:pointer; }
    button { border:0; background:none; }
    :is(a, button, input, .buku):focus-visible { outline:2px solid var(--biru); outline-offset:2px; }
    svg.ikon { width:22px; height:22px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; flex:none; }
    [hidden] { display:none !important; }

    .isi { max-width:640px; margin:0 auto; padding:16px 16px calc(92px + env(safe-area-inset-bottom)); }
    .atas { display:flex; align-items:center; gap:12px; margin-bottom:14px; }
    .avatar-form { flex:none; }
    .avatar-wrap { position:relative; display:block; width:48px; height:48px; }
    .avatar { width:48px; height:48px; border-radius:50%; object-fit:cover; display:block; border:1px solid var(--garis); background:#e2e8f0; }
    .avatar-badge { position:absolute; right:-2px; bottom:-2px; width:20px; height:20px; border-radius:50%; background:var(--biru); color:#fff; display:grid; place-items:center; border:2px solid #fff; }
    .avatar-badge svg { width:10px; height:10px; }
    .atas > div { flex:1; min-width:0; }
    .atas small { display:block; color:var(--abu); font-size:12px; }
    .atas h1 { font-size:18px; font-weight:800; line-height:1.25; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .keluar { width:44px; height:44px; display:grid; place-items:center; border-radius:12px; background:#fff; border:1px solid var(--garis); color:var(--abu); flex:none; }
    .keluar:hover { background:var(--biru-muda); color:var(--biru); border-color:var(--biru-muda); }
    .keluar:active { opacity:.85; }
    .pesan { background:#e8f7ee; color:#17663a; border-radius:12px; padding:12px 14px; font-size:14px; font-weight:600; margin-bottom:12px; }
    .pesan.err { background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; }

    .judul-halaman { font-size:20px; font-weight:800; letter-spacing:-.02em; margin-bottom:12px; }
    .cari { position:sticky; top:0; z-index:5; background:var(--latar); padding:4px 0 8px; margin:0 0 6px; }
    .cari svg { position:absolute; left:14px; top:17px; color:var(--abu); width:20px; height:20px; pointer-events:none; }
    .cari input { width:100%; height:46px; border:1px solid var(--garis); border-radius:12px; background:#fff; padding:0 14px 0 44px; font-size:16px; }
    .cari input:focus { border-color:var(--biru); }

    .chips { display:flex; gap:8px; overflow-x:auto; margin:0 0 12px; padding:2px 0; scrollbar-width:none; }
    .chips::-webkit-scrollbar { display:none; }
    .chips button { flex:none; min-height:44px; padding:0 14px; border-radius:10px; background:#fff; border:1px solid var(--garis); font-size:13px; font-weight:600; color:var(--abu); }
    .chips button:hover { border-color:var(--biru); color:var(--biru); }
    .chips button[aria-pressed="true"] { background:var(--biru); border-color:var(--biru); color:#fff; }

    .ingat { display:flex; align-items:center; gap:12px; width:100%; min-height:48px; text-align:left; background:var(--biru); color:#fff; border-radius:12px; padding:12px 14px; margin-bottom:12px; }
    .ingat:hover { filter:brightness(.95); }
    .ingat span { flex:1; min-width:0; }
    .ingat b { display:block; font-size:14px; }
    .ingat small { display:block; font-size:12px; color:#e0f2fe; }
    .ingat.telat { background:#b91c1c; }
    .ingat.telat small { color:#fee2e2; }

    .daftar { display:flex; flex-direction:column; gap:10px; }
    .buku { display:flex; gap:12px; padding:12px; background:#fff; border:1px solid var(--garis); border-radius:14px; min-width:0; }
    .buku:hover { border-color:var(--biru); }
    .buku:active { background:var(--biru-muda); }
    .sampul { position:relative; width:60px; height:84px; border-radius:8px; overflow:hidden; flex:none; display:grid; place-items:center; background:var(--biru-muda); color:var(--biru); font-size:22px; font-weight:800; }
    .sampul img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; }
    .buku .info { flex:1; min-width:0; display:flex; flex-direction:column; }
    .buku h3 { font-size:14px; font-weight:700; line-height:1.35; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
    .satu-baris { white-space:nowrap; overflow:hidden; text-overflow:ellipsis; font-size:12px; color:var(--abu); }
    .bawah { display:flex; justify-content:space-between; align-items:center; gap:8px; margin-top:auto; padding-top:6px; font-size:12px; font-weight:700; }
    .rak { display:flex; align-items:center; gap:4px; min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .rak svg { width:15px; height:15px; color:var(--biru); flex:none; }
    .label { flex:none; font-size:12px; font-weight:700; padding:3px 10px; border-radius:8px; background:#e8f7ee; color:#17663a; }
    .label.kuning { background:#fff4dc; color:#8a5a00; }
    .label.merah { background:#fdeaed; color:#b4213a; }

    #daftar-pinjaman { display:flex; flex-direction:column; gap:12px; }
    .pinjaman { background:#fff; border:1px solid var(--garis); border-radius:14px; padding:14px; }
    .pinjaman header { display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:8px; }
    .kode { font-family:ui-monospace,monospace; font-size:12px; color:var(--abu); }
    .pinjaman h3 { font-size:15px; font-weight:700; line-height:1.35; }
    .tanggal { display:flex; justify-content:space-between; gap:12px; margin-top:12px; padding-top:12px; border-top:1px dashed var(--garis); }
    .tanggal small { display:block; font-size:12px; color:var(--abu); }
    .tanggal b { font-size:13px; }
    .tanggal div:last-child { text-align:right; }

    .kartu { background:#fff; border:1px solid var(--garis); border-radius:16px; overflow:hidden; text-align:center; }
    .kartu .kepala { background:var(--biru); color:#fff; padding:18px 16px; }
    .kartu-profil { display:flex; align-items:center; gap:14px; text-align:left; }
    .kartu-foto { width:60px; height:60px; border-radius:12px; object-fit:cover; border:2px solid rgba(255,255,255,.4); background:#0c4a6e; flex:none; }
    .kartu-identitas { min-width:0; }
    .kartu .kepala small { display:block; font-size:11px; letter-spacing:.04em; text-transform:uppercase; color:#e0f2fe; margin-bottom:4px; }
    .kartu .kepala b { display:block; font-size:18px; line-height:1.25; word-break:break-word; }
    .kartu-kelas { display:inline-block; margin-top:4px; font-size:12px; font-weight:700; color:#e0f2fe; }
    .kartu .barcode { padding:22px 16px 16px; }
    #siswa-barcode-canvas { max-width:100%; height:80px; }
    .nis { font-family:ui-monospace,monospace; font-size:16px; font-weight:700; letter-spacing:.12em; margin-top:8px; }
    .catatan { border-top:1px dashed var(--garis); padding:14px 16px; font-size:13px; color:var(--abu); }
    .kartu-aksi { margin-top:14px; display:flex; flex-direction:column; align-items:stretch; gap:8px; }
    .kartu-tombol-row { display:flex; flex-wrap:wrap; gap:8px; }
    .btn-foto { display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:44px; padding:0 16px; border-radius:12px; background:var(--biru); color:#fff; font-size:14px; font-weight:700; border:0; flex:1 1 auto; }
    .btn-foto:hover { filter:brightness(.95); }
    .btn-foto:active { opacity:.85; }
    .btn-cetak { display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:44px; padding:0 16px; border-radius:12px; background:#fff; color:var(--biru); border:1px solid var(--biru); font-size:14px; font-weight:700; flex:1 1 auto; }
    .btn-cetak:hover { background:var(--biru-muda); }
    .kartu-aksi-note { font-size:12px; color:var(--abu); }
    .sandi-box { margin-top:20px; background:#fff; border:1px solid var(--garis); border-radius:16px; padding:16px; }
    .sandi-box h3 { font-size:16px; font-weight:800; margin-bottom:12px; }
    .sandi-field { margin-bottom:12px; }
    .sandi-field label { display:block; font-size:13px; font-weight:600; margin-bottom:4px; color:var(--tinta); }
    .sandi-field input { width:100%; min-height:46px; padding:0 12px; border:1px solid var(--garis); border-radius:12px; font-size:16px; background:#fff; }
    .sandi-field input:focus { border-color:var(--biru); }
    .btn-sandi { width:100%; min-height:46px; border-radius:12px; background:var(--biru); color:#fff; font-size:14px; font-weight:700; }
    .btn-sandi:hover { filter:brightness(.95); }
    @media print {
      nav, .atas, .kartu-aksi, .sandi-box, .judul-halaman, .pesan { display:none !important; }
      body { background:#fff; }
      .isi { padding:0; max-width:420px; }
      .kartu { border:1px solid #cbd5e1; }
    }
    .kosong { text-align:center; color:var(--abu); padding:32px 16px; font-size:14px; }

    .alat { display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; font-size:13px; color:var(--abu); }
    .saklar { display:inline-flex; align-items:center; gap:8px; min-height:44px; padding:0 4px; font-weight:600; }
    .saklar input { width:20px; height:20px; accent-color:var(--biru); }
    .sisa { display:block; margin-top:12px; padding:8px 12px; border-radius:10px; font-size:12px; font-weight:700; background:var(--biru-muda); color:var(--biru); }
    .sisa.merah { background:#fdeaed; color:#b4213a; }
    dialog { border:0; padding:20px 16px calc(20px + env(safe-area-inset-bottom)); width:100%; max-width:480px; margin:auto auto 0; border-radius:20px 20px 0 0; color:var(--tinta); }
    dialog::backdrop { background:rgba(15,23,42,.55); }
    .rinci { display:flex; gap:14px; margin-bottom:16px; }
    .rinci .sampul { width:88px; height:122px; }
    .rinci h3 { font-size:17px; line-height:1.3; margin-bottom:6px; }
    .rinci p { font-size:14px; color:var(--abu); }
    .fakta { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:16px; }
    .fakta div { background:var(--latar); border:1px solid var(--garis); border-radius:12px; padding:12px; }
    .fakta small { display:block; font-size:12px; color:var(--abu); }
    .fakta b { font-size:16px; }
    .tutup { width:100%; min-height:46px; border-radius:12px; background:var(--biru); color:#fff; font-size:14px; font-weight:700; }
    .tutup:hover { filter:brightness(.95); }

    nav { position:fixed; left:0; right:0; bottom:0; z-index:10; background:#fff; border-top:1px solid var(--garis); display:grid; grid-template-columns:repeat(4,1fr); gap:4px; padding:6px 8px calc(6px + env(safe-area-inset-bottom)); }
    nav .menu { position:relative; display:flex; flex-direction:column; align-items:center; gap:2px; min-height:48px; justify-content:center; border-radius:10px; font-size:12px; font-weight:700; color:var(--abu); }
    nav .menu:hover { color:var(--biru); }
    nav .menu[aria-current="page"] { color:var(--biru); background:var(--biru-muda); }
    nav .angka { position:absolute; top:2px; left:calc(50% + 8px); min-width:18px; height:18px; padding:0 5px; border-radius:99px; background:#b91c1c; color:#fff; font-size:11px; display:grid; place-items:center; }
    .merek { display:none; }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { transition:none !important; animation:none !important; scroll-behavior:auto !important; }
    }

    @media (min-width:600px) {
      .isi { max-width:760px; padding:24px 24px calc(96px + env(safe-area-inset-bottom)); }
      #siswa-buku-grid, #daftar-pinjaman { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
      .kartu { max-width:440px; }
    }

    @media (min-width:900px) {
      dialog { margin:auto; border-radius:20px; padding:24px; }
      body { padding-left:232px; }
      nav { top:0; right:auto; width:232px; display:flex; flex-direction:column; gap:6px; padding:24px 16px; border-top:0; border-right:1px solid var(--garis); }
      nav .menu { flex-direction:row; justify-content:flex-start; gap:12px; padding:0 14px; font-size:14px; }
      nav .angka { position:static; margin-left:auto; }
      .merek { display:block; font-weight:800; font-size:16px; line-height:1.3; padding:0 14px 20px; }
      .isi { max-width:1040px; padding:32px; }
      .chips { flex-wrap:wrap; margin:0 0 16px; padding:0; }
      #siswa-buku-grid { grid-template-columns:repeat(auto-fill,minmax(300px,1fr)); }
      #daftar-pinjaman { grid-template-columns:repeat(auto-fill,minmax(320px,1fr)); }
      .kartu { max-width:420px; }
    }
  </style>
</head>
<body>
  @php
    $nama = session('user_name', $siswa->nama_lengkap ?? 'Siswa');
    $kelas = $siswa->kelas_jabatan ?? session('user_kelas', '-');
    $nis = $siswa->nis_nip ?? session('user_nis');
    $aktif = $riwayatPinjam->whereIn('status', ['dipinjam', 'terlambat']);
    $jumlahTelat = $riwayatPinjam->where('status', 'terlambat')->count();
    $terdekat = $aktif->sortBy('tanggal_jatuh_tempo')->first();
  @endphp

  <nav aria-label="Navigasi utama">
    <p class="merek">Perpustakaan<br>SMKN 1 Metro</p>
    <button type="button" class="menu" data-menu="katalog" aria-current="page" onclick="switchSiswaTab('katalog')">
      <svg class="ikon" aria-hidden="true" viewBox="0 0 24 24"><path d="M4 5a2 2 0 0 1 2-2h13v15H6a2 2 0 0 0-2 2V5zM4 20a2 2 0 0 0 2 1h13"/></svg>Buku
    </button>
    <button type="button" class="menu" data-menu="pinjaman" onclick="switchSiswaTab('pinjaman')">
      <svg class="ikon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Pinjaman
      @if($aktif->count() > 0)<span class="angka">{{ $aktif->count() }}</span>@endif
    </button>
    <a class="menu" href="{{ route('pinjam.cepat') }}">
      <svg class="ikon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>Pinjam
    </a>
    <button type="button" class="menu" data-menu="kartu" onclick="switchSiswaTab('kartu')">
      <svg class="ikon" aria-hidden="true" viewBox="0 0 24 24"><path d="M3 6v12M7 6v12M10 6v12M14 6v12M18 6v12M21 6v12"/></svg>Kartu
    </button>
  </nav>

  <main class="isi">
    <header class="atas">
      <form action="{{ route('siswa.foto.update') }}" method="POST" enctype="multipart/form-data" id="form-foto-siswa" class="avatar-form">
        @csrf
        <label for="foto-siswa-input" class="avatar-wrap" title="Ubah foto profil">
          <img class="avatar" width="48" height="48" src="{{ ($siswa && !empty($siswa->foto)) ? $siswa->foto : session('user_avatar', 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100') }}" alt="Foto profil {{ $nama }}">
          <span class="avatar-badge" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
          </span>
        </label>
        <input type="file" id="foto-siswa-input" name="foto" accept="image/png,image/jpeg,image/webp" hidden onchange="if(this.files.length){document.getElementById('form-foto-siswa').submit();}">
      </form>
      <div>
        <small>{{ $kelas }}</small>
        <h1>{{ $nama }}</h1>
      </div>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="keluar" aria-label="Keluar" title="Keluar">
          <svg class="ikon" aria-hidden="true" viewBox="0 0 24 24"><path d="M9 4H5v16h4M15 8l4 4-4 4M19 12H9"/></svg>
        </button>
      </form>
    </header>

    @if(session('success'))
      <p class="pesan" id="pesan">{{ session('success') }}</p>
    @endif
    @if(session('error'))
      <p class="pesan err">{{ session('error') }}</p>
    @endif
    @error('foto')
      <p class="pesan err">{{ $message }}</p>
    @enderror
    @error('password_lama')
      <p class="pesan err">{{ $message }}</p>
    @enderror
    @error('password_baru')
      <p class="pesan err">{{ $message }}</p>
    @enderror

    <!-- KATALOG -->
    <section id="siswa-tab-katalog">
      @if($terdekat)
        <button type="button" class="ingat {{ $jumlahTelat > 0 ? 'telat' : '' }}" onclick="switchSiswaTab('pinjaman')">
          <span>
            <b>{{ $jumlahTelat > 0 ? $jumlahTelat.' pinjaman terlambat' : $aktif->count().' pinjaman aktif' }}</b>
            <small>Jatuh tempo terdekat {{ date('d/m/Y', strtotime($terdekat->tanggal_jatuh_tempo)) }}</small>
          </span>
          <svg class="ikon" viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></svg>
        </button>
      @endif

      <div class="cari">
        <svg class="ikon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
        <input type="search" id="siswa-search-buku" aria-label="Cari judul atau penulis" oninput="filterKatalogSiswa()" placeholder="Cari judul atau penulis">
      </div>

      <div class="chips">
        @foreach(['' => 'Semua', 'Akuntansi & Keuangan (AKL)' => 'AKL', 'Bisnis Daring & Pemasaran (BDP)' => 'BDP', 'Tata Kelola Perkantoran (OTKP)' => 'OTKP', 'Perhotelan' => 'Perhotelan', 'Tata Boga' => 'Tata Boga', 'Usaha Perjalanan Wisata (UPW)' => 'UPW', 'Novel & Sastra' => 'Novel', 'Umum & Self Improvement' => 'Pengembangan Diri'] as $nilai => $teks)
          <button type="button" data-kategori="{{ $nilai }}" aria-pressed="{{ $nilai === '' ? 'true' : 'false' }}" onclick="pilihKategori(this)">{{ $teks }}</button>
        @endforeach
      </div>

      <div class="alat">
        <span id="jumlah-buku">{{ $bukuList->count() }} buku</span>
        <label class="saklar"><input type="checkbox" id="hanya-tersedia" onchange="filterKatalogSiswa()"> Tersedia saja</label>
      </div>

      <div class="daftar" id="siswa-buku-grid">
        @foreach($bukuList as $b)
          <article class="buku siswa-buku-card" role="button" tabindex="0" onclick="bukaBuku(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();bukaBuku(this);}" data-stok="{{ $b->stok_tersedia }}" data-rak="{{ $b->lokasi_rak }}" data-judul="{{ strtolower($b->judul_buku) }}" data-penulis="{{ strtolower($b->penulis) }}" data-kategori="{{ $b->kategori }}">
            <div class="sampul">
              {{ strtoupper(substr($b->judul_buku, 0, 1)) }}
              <img src="{{ $b->cover_url }}" width="60" height="84" alt="" loading="lazy" onerror="this.remove()">
            </div>
            <div class="info">
              <h3>{{ $b->judul_buku }}</h3>
              <p class="satu-baris">{{ $b->penulis }}</p>
              <p class="satu-baris">{{ $b->kategori }}</p>
              <div class="bawah">
                <span class="rak">
                  <svg class="ikon" aria-hidden="true" viewBox="0 0 24 24"><path d="M12 21s-7-6-7-11a7 7 0 0 1 14 0c0 5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                  Rak {{ $b->lokasi_rak }}
                </span>
                <span class="label {{ $b->stok_tersedia > 0 ? '' : 'merah' }}">{{ $b->stok_tersedia > 0 ? 'Stok '.$b->stok_tersedia : 'Habis' }}</span>
              </div>
            </div>
          </article>
        @endforeach
      </div>
      <p class="kosong" id="siswa-buku-kosong" hidden>Buku tidak ditemukan.</p>
    </section>

    <!-- PINJAMAN -->
    <section id="siswa-tab-pinjaman" hidden>
      <h2 class="judul-halaman">Pinjaman saya</h2>
      <div id="daftar-pinjaman">
        @forelse($riwayatPinjam as $trx)
          @php
            $detail = $trx->detailTransaksi->first();
            $buku = $detail->buku ?? null;
            $hari = (int) round((strtotime(date('Y-m-d', strtotime($trx->tanggal_jatuh_tempo))) - strtotime(date('Y-m-d'))) / 86400);
          @endphp
          <article class="pinjaman">
            <header>
              <span class="kode">{{ $trx->kode_transaksi }}</span>
              @if($trx->status === 'dipinjam')
                <span class="label kuning">Dipinjam</span>
              @elseif($trx->status === 'dikembalikan')
                <span class="label">Kembali</span>
              @else
                <span class="label merah">Terlambat</span>
              @endif
            </header>
            <h3>{{ $buku->judul_buku ?? 'Buku dipinjam' }}</h3>
            @if($buku)<p class="satu-baris">Rak {{ $buku->lokasi_rak }} &bull; {{ $buku->kategori }}</p>@endif
            <div class="tanggal">
              <div><small>Pinjam</small><b>{{ date('d/m/Y', strtotime($trx->tanggal_pinjam)) }}</b></div>
              <div><small>Jatuh tempo</small><b>{{ date('d/m/Y', strtotime($trx->tanggal_jatuh_tempo)) }}</b></div>
            </div>
            @if($trx->status !== 'dikembalikan')
              <span class="sisa {{ $hari < 0 || $trx->status === 'terlambat' ? 'merah' : '' }}">{{ $hari > 1 ? $hari.' hari lagi' : ($hari === 1 ? 'Kembalikan besok' : ($hari === 0 ? 'Kembalikan hari ini' : 'Lewat '.abs($hari).' hari')) }}</span>
            @endif
          </article>
        @empty
          <p class="kosong">Kamu belum meminjam buku.</p>
        @endforelse
      </div>
    </section>

    <!-- KARTU ANGGOTA -->
    <section id="siswa-tab-kartu" hidden>
      <h2 class="judul-halaman">Kartu anggota</h2>
      <div class="kartu">
        <div class="kepala">
          <div class="kartu-profil">
            <img class="kartu-foto" width="60" height="60" src="{{ ($siswa && !empty($siswa->foto)) ? $siswa->foto : session('user_avatar', 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100') }}" alt="Foto profil {{ $nama }}">
            <div class="kartu-identitas">
              <small>Perpustakaan SMKN 1 Metro</small>
              <b>{{ $nama }}</b>
              <span class="kartu-kelas">{{ $kelas }}</span>
            </div>
          </div>
        </div>
        @if($nis)
          <div class="barcode">
            <svg id="siswa-barcode-canvas"></svg>
            <p class="nis">{{ $nis }}</p>
          </div>
          <p class="catatan">Tunjukkan barcode ini ke petugas saat meminjam buku.</p>
        @else
          <p class="kosong">NIS belum terdaftar. Hubungi petugas perpustakaan.</p>
        @endif
      </div>
      <div class="kartu-aksi">
        <div class="kartu-tombol-row">
          <button type="button" class="btn-foto" onclick="document.getElementById('foto-siswa-input').click()">
            <svg class="ikon" aria-hidden="true" viewBox="0 0 24 24" style="width:18px;height:18px;"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
            Ganti Foto
          </button>
          <button type="button" class="btn-cetak" onclick="window.print()">
            <svg class="ikon" aria-hidden="true" viewBox="0 0 24 24" style="width:18px;height:18px;"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Cetak Kartu
          </button>
        </div>
        <p class="kartu-aksi-note">Format foto JPG/PNG/WEBP, maks. 2MB.</p>
      </div>

      <form action="{{ route('siswa.password.update') }}" method="POST" class="sandi-box">
        @csrf
        <h3>Ubah Password</h3>
        <div class="sandi-field">
          <label for="siswa-pass-lama">Password Lama</label>
          <input type="password" id="siswa-pass-lama" name="password_lama" required autocomplete="current-password">
        </div>
        <div class="sandi-field">
          <label for="siswa-pass-baru">Password Baru (min. 6 karakter)</label>
          <input type="password" id="siswa-pass-baru" name="password_baru" required minlength="6" autocomplete="new-password">
        </div>
        <div class="sandi-field">
          <label for="siswa-pass-konfirmasi">Ulangi Password Baru</label>
          <input type="password" id="siswa-pass-konfirmasi" name="password_baru_confirmation" required minlength="6" autocomplete="new-password">
        </div>
        <button type="submit" class="btn-sandi">Simpan Password Baru</button>
      </form>
    </section>
  </main>

  <dialog id="rincian-buku" onclick="if(event.target===this)this.close()">
    <div class="rinci">
      <div class="sampul" id="rinci-sampul"></div>
      <div>
        <h3 id="rinci-judul"></h3>
        <p id="rinci-penulis"></p>
        <p id="rinci-kategori"></p>
      </div>
    </div>
    <div class="fakta">
      <div><small>Lokasi rak</small><b id="rinci-rak"></b></div>
      <div><small>Stok tersedia</small><b id="rinci-stok"></b></div>
    </div>
    <button type="button" class="tutup" onclick="this.closest('dialog').close()">Tutup</button>
  </dialog>

  <script>
    function bukaBuku(kartu) {
      const isi = (id, teks) => document.getElementById(id).textContent = teks;
      document.getElementById('rinci-sampul').innerHTML = kartu.querySelector('.sampul').innerHTML;
      isi('rinci-judul', kartu.querySelector('h3').textContent);
      isi('rinci-penulis', kartu.querySelectorAll('.satu-baris')[0].textContent);
      isi('rinci-kategori', kartu.dataset.kategori);
      isi('rinci-rak', kartu.dataset.rak);
      isi('rinci-stok', Number(kartu.dataset.stok) > 0 ? kartu.dataset.stok : 'Habis');
      document.getElementById('rincian-buku').showModal();
    }

    let kategoriAktif = '';

    function switchSiswaTab(tab) {
      ['katalog', 'pinjaman', 'kartu'].forEach(nama => {
        document.getElementById('siswa-tab-' + nama).hidden = nama !== tab;
      });
      document.querySelectorAll('[data-menu]').forEach(menu => {
        if (menu.dataset.menu === tab) menu.setAttribute('aria-current', 'page');
        else menu.removeAttribute('aria-current');
      });
      window.scrollTo(0, 0);
    }

    function pilihKategori(tombol) {
      kategoriAktif = tombol.dataset.kategori;
      document.querySelectorAll('.chips button').forEach(b => b.setAttribute('aria-pressed', b === tombol));
      filterKatalogSiswa();
    }

    function filterKatalogSiswa() {
      const q = document.getElementById('siswa-search-buku').value.toLowerCase();
      const hanyaTersedia = document.getElementById('hanya-tersedia').checked;
      let tampil = 0;
      document.querySelectorAll('.siswa-buku-card').forEach(card => {
        const cocok = (card.dataset.judul.includes(q) || card.dataset.penulis.includes(q))
          && (!kategoriAktif || card.dataset.kategori === kategoriAktif)
          && (!hanyaTersedia || Number(card.dataset.stok) > 0);
        card.hidden = !cocok;
        if (cocok) tampil++;
      });
      document.getElementById('jumlah-buku').textContent = tampil + ' buku';
      document.getElementById('siswa-buku-kosong').hidden = tampil > 0;
      document.getElementById('siswa-buku-grid').hidden = tampil === 0;
    }

    const nis = @json($siswa->nis_nip ?? session('user_nis'));
    if (nis && window.JsBarcode) {
      JsBarcode('#siswa-barcode-canvas', String(nis), { format: 'CODE128', width: 2, height: 80, margin: 0, displayValue: false });
    }
  </script>
</body>
</html>