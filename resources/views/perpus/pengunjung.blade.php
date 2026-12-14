<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Absen Pengunjung - Perpustakaan SMKN 1 Metro</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root { --biru:#0369a1; --biru-muda:#e0f2fe; --tinta:#0f172a; --abu:#475569; --garis:#e2e8f0; --latar:#f8fafc; }
    * { box-sizing:border-box; margin:0; padding:0; }
    body { font-family:'Plus Jakarta Sans',system-ui,sans-serif; background:var(--latar); color:var(--tinta); font-size:14px; line-height:1.45; }
    a { color:inherit; text-decoration:none; }
    button, input, select { font:inherit; color:inherit; }
    button { cursor:pointer; }
    :is(a, button, input, select):focus-visible { outline:2px solid var(--biru); outline-offset:2px; }
    header { background:#fff; border-bottom:1px solid var(--garis); }
    .topbar { max-width:720px; margin:0 auto; padding:12px 16px; display:flex; align-items:center; justify-content:space-between; gap:12px; }
    .topbar strong { display:block; font-size:16px; font-weight:800; }
    .topbar small { display:block; font-size:12px; color:var(--abu); }
    .btn-link { display:inline-flex; align-items:center; min-height:44px; padding:0 14px; border-radius:10px; border:1px solid var(--garis); font-size:13px; font-weight:700; background:#fff; }
    main { max-width:720px; margin:0 auto; padding:16px; display:flex; flex-direction:column; gap:16px; }
    .pesan { background:#e8f7ee; color:#17663a; border:1px solid #bbf7d0; border-radius:12px; padding:12px 14px; font-weight:600; }
    .pesan.err { background:#fef2f2; color:#b91c1c; border-color:#fecaca; }
    .card { background:#fff; border:1px solid var(--garis); border-radius:16px; padding:16px; }
    .card h1 { font-size:20px; font-weight:800; margin-bottom:4px; }
    .card h2 { font-size:18px; font-weight:800; margin-bottom:12px; }
    .sub { font-size:13px; color:var(--abu); margin-bottom:14px; }
    .field { margin-bottom:12px; }
    .field label { display:block; font-size:13px; font-weight:700; margin-bottom:4px; }
    .field input, .field select { width:100%; min-height:46px; padding:0 12px; border:1px solid #cbd5e1; border-radius:12px; font-size:16px; background:#fff; }
    .field input:focus, .field select:focus { border-color:var(--biru); }
    .btn-submit { width:100%; min-height:48px; border:0; border-radius:12px; background:var(--biru); color:#fff; font-size:14px; font-weight:700; }
    .btn-submit:hover { filter:brightness(.95); }
    .daftar { display:flex; flex-direction:column; gap:8px; }
    .baris { display:flex; justify-content:space-between; align-items:center; gap:10px; padding:12px; border:1px solid var(--garis); border-radius:12px; background:var(--latar); }
    .baris b { display:block; font-size:14px; }
    .baris small { display:block; font-size:12px; color:var(--abu); }
    .badge { flex:none; font-size:12px; font-weight:700; padding:4px 10px; border-radius:8px; background:var(--biru-muda); color:var(--biru); }
    .kosong { text-align:center; color:var(--abu); padding:24px 12px; }
  </style>
</head>
<body>
  <header>
    <div class="topbar">
      <div>
        <strong>Buku Pengunjung Digital</strong>
        <small>Perpustakaan SMKN 1 Metro</small>
      </div>
      <div style="display:flex; gap:8px;">
        <a href="{{ route('profil.perpustakaan') }}" class="btn-link">Profil</a>
        <a href="{{ route('pinjam.cepat') }}" class="btn-link">Pinjam Buku</a>
      </div>
    </div>
  </header>

  <main>
    @if(session('success'))
      <p class="pesan">{{ session('success') }}</p>
    @endif
    @if($errors->any())
      <p class="pesan err">{{ $errors->first() }}</p>
    @endif

    <section class="card">
      <h1>Absen Masuk Perpustakaan</h1>
      <p class="sub">Silakan isi daftar hadir sebelum membaca atau meminjam buku.</p>

      <form action="{{ route('pengunjung.store') }}" method="POST">
        @csrf
        <div class="field">
          <label for="nama_pengunjung">Nama Lengkap *</label>
          <input type="text" id="nama_pengunjung" name="nama_pengunjung" list="daftar-siswa-datalist" required placeholder="Ketik atau pilih nama siswa" autocomplete="off" oninput="isiKelasOtomatis(this.value)">
          <datalist id="daftar-siswa-datalist">
            @foreach($siswaList as $s)
              <option value="{{ $s->nama_lengkap }}" data-kelas="{{ $s->kelas_jabatan }}"></option>
            @endforeach
          </datalist>
        </div>
        <div class="field">
          <label for="kelas_jabatan">Kelas / Jabatan</label>
          <input type="text" id="kelas_jabatan" name="kelas_jabatan" placeholder="Contoh: XI AKL 1 / Guru">
        </div>
        <div class="field">
          <label for="keperluan">Keperluan Kunjungan *</label>
          <select id="keperluan" name="keperluan" required>
            <option value="Baca di Tempat">Baca di Tempat</option>
            <option value="Pinjam Buku">Pinjam Buku</option>
            <option value="Kembalikan Buku">Kembalikan Buku</option>
            <option value="Wi-Fi / Tugas">Wi-Fi / Tugas</option>
          </select>
        </div>
        <button type="submit" class="btn-submit">Catat Kehadiran</button>
      </form>
    </section>

    <section class="card">
      <h2>Pengunjung Hari Ini ({{ $kunjunganHariIni->count() }})</h2>
      <div class="daftar">
        @forelse($kunjunganHariIni as $k)
          <div class="baris">
            <div style="min-width:0;">
              <b>{{ $k->nama_pengunjung }}</b>
              <small>{{ $k->kelas_jabatan ?: 'Umum' }} &bull; {{ $k->created_at ? $k->created_at->format('H:i') : '-' }} WIB</small>
            </div>
            <span class="badge">{{ $k->keperluan }}</span>
          </div>
        @empty
          <p class="kosong">Belum ada pengunjung tercatat hari ini.</p>
        @endforelse
      </div>
    </section>
  </main>

  <script>
    const kelasMap = @json($siswaList->pluck('kelas_jabatan', 'nama_lengkap'));
    function isiKelasOtomatis(nama) {
      const inputKelas = document.getElementById('kelas_jabatan');
      if (kelasMap[nama] && inputKelas) {
        inputKelas.value = kelasMap[nama];
      }
    }
  </script>
</body>
</html>
