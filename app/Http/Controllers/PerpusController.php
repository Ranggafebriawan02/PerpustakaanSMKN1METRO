<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Petugas;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\BukuHilang;
use App\Models\Pengaturan;
use App\Models\Kunjungan;

class PerpusController extends Controller
{
    /**
     * Halaman Profil Resmi & Tata Tertib Perpustakaan SMKN 1 Metro
     */
    public function showProfil()
    {
        $pengaturan = Pengaturan::first();
        $totalJudul = Buku::count();
        $totalEksemplar = Buku::sum('stok_total');
        return view('perpus.profil', compact('pengaturan', 'totalJudul', 'totalEksemplar'));
    }

    /**
     * Halaman Absen Pengunjung Digital
     */
    public function showPengunjung()
    {
        $siswaList = Anggota::where('role', 'siswa')->orderBy('nama_lengkap', 'asc')->get();
        $kunjunganHariIni = Kunjungan::whereDate('created_at', today())->latest()->take(50)->get();
        return view('perpus.pengunjung', compact('siswaList', 'kunjunganHariIni'));
    }

    /**
     * Simpan Absen Pengunjung Digital
     */
    public function storePengunjung(Request $request)
    {
        $validated = $request->validate([
            'nama_pengunjung' => 'required|string|max:150',
            'kelas_jabatan' => 'nullable|string|max:80',
            'nis_nip' => 'nullable|string|max:30',
            'keperluan' => 'required|in:Baca di Tempat,Pinjam Buku,Kembalikan Buku,Wi-Fi / Tugas',
        ], [
            'nama_pengunjung.required' => 'Nama pengunjung wajib diisi.',
        ]);

        if (empty($validated['nis_nip'])) {
            $anggota = Anggota::where('nama_lengkap', trim($validated['nama_pengunjung']))->first();
            if ($anggota) {
                $validated['nis_nip'] = $anggota->nis_nip;
                $validated['kelas_jabatan'] = $validated['kelas_jabatan'] ?: $anggota->kelas_jabatan;
            }
        }

        Kunjungan::create($validated);

        return redirect()->route('pengunjung.index')->with('success', 'Absen pengunjung berhasil dicatat.');
    }

    /**
     * Ambil data kunjungan untuk halaman petugas (dengan filter periode)
     */
    public function dataKunjungan(Request $request)
    {
        $periode = $request->query('periode', 'hari');
        $tampil = $request->query('tampil', '50');
        $urutan = $request->query('urutan', 'baru_ke_lama');

        $query = Kunjungan::query();

        // Apply filter berdasarkan periode
        switch ($periode) {
            case 'hari':
                $query->whereDate('created_at', today());
                break;
            case 'minggu':
                $query->whereBetween('created_at', [
                    today()->startOfWeek(),
                    today()->endOfWeek()
                ]);
                break;
            case 'bulan':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                break;
            case '3bulan':
                $query->whereBetween('created_at', [
                    now()->subMonths(3)->startOfDay(),
                    now()->endOfDay()
                ]);
                break;
            default:
                // Semua waktu
                break;
        }

        // Apply urutan
        if ($urutan === 'lama_ke_baru') {
            $query->latest('created_at');
        } else {
            $query->oldest('created_at');
        }

        $total = $query->count();
        $kunjungan = $query->latest('created_at')
            ->take((int) $tampil)
            ->get(['id_kunjungan', 'nis_nip', 'nama_pengunjung', 'kelas_jabatan', 'keperluan', 'created_at']);

        return response()->json([
            'status' => 'success',
            'kunjungan' => $kunjungan,
            'total' => $total
        ]);
    }

    /**
     * Ekspor laporan kunjungan (CSV)
     */
    public function laporanKunjungan(Request $request)
    {
        $periode = $request->query('periode', 'semua');

        $query = Kunjungan::query();

        // Apply filter berdasarkan periode
        switch ($periode) {
            case 'hari':
                $query->whereDate('created_at', today());
                break;
            case 'minggu':
                $query->whereBetween('created_at', [
                    today()->startOfWeek(),
                    today()->endOfWeek()
                ]);
                break;
            case 'bulan':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                break;
            case '3bulan':
                $query->whereBetween('created_at', [
                    now()->subMonths(3)->startOfDay(),
                    now()->endOfDay()
                ]);
                break;
            default:
                // Semua waktu
                break;
        }

        $kunjungan = $query->latest('created_at')->get(['id_kunjungan', 'nis_nip', 'nama_pengunjung', 'kelas_jabatan', 'keperluan', 'created_at']);

        $filename = 'laporan-kunjungan-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($kunjungan) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'NIS/NIP', 'Nama Pengunjung', 'Kelas/Jabatan', 'Keperluan', 'Tanggal Kunjungan']);

            foreach ($kunjungan as $k) {
                $tanggal = $k->created_at ? $k->created_at->format('Y-m-d') : '-';
                fputcsv($out, [
                    $k->id_kunjungan,
                    $k->nis_nip ?: '-',
                    $k->nama_pengunjung ?: '-',
                    $k->kelas_jabatan ?: '-',
                    $k->keperluan ?: '-',
                    $tanggal,
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
    /**
     * Tampilkan Halaman Pure Peminjaman (Jam Pelajaran)
     */
    public function showPinjamCepat()
    {
        $siswaList = Anggota::where('role', 'siswa')->orderBy('nama_lengkap', 'asc')->get();
        $pinjamanAktif = Transaksi::with(['anggota', 'detailTransaksi.buku'])
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->latest()
            ->get();
        return view('perpus.pinjam-cepat', compact('siswaList', 'pinjamanAktif'));
    }

    /**
     * Simpan Peminjaman Cepat Jam Pelajaran (Pure Peminjaman: Nama, Kelas, Buku Multiple)
     */
    public function storePinjamCepat(Request $request)
    {
        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:150',
            'kelas' => 'required|string|max:50',
            'id_buku' => 'nullable|array|min:1',
            'id_buku.*' => 'required|exists:buku,id_buku',
            'single_id_buku' => 'nullable|exists:buku,id_buku', // fallback compatibility
        ], [
            'nama_siswa.required' => 'Nama siswa peminjam wajib diisi!',
            'kelas.required' => 'Silakan pilih kelas Anda!',
            'id_buku.min' => 'Pilih minimal satu buku yang ingin dipinjam!',
        ]);

        // Kumpulkan ID buku yang dipinjam
        $bukuIds = $request->input('id_buku', []);
        if (empty($bukuIds) && $request->filled('single_id_buku')) {
            $bukuIds = [$request->input('single_id_buku')];
        }

        if (empty($bukuIds)) {
            return redirect()->back()->withErrors(['id_buku' => 'Silakan pilih minimal 1 buku yang ingin dipinjam!']);
        }

        // Cek stok buku-buku yang dipilih
        $bukuList = Buku::whereIn('id_buku', $bukuIds)->get();
        foreach ($bukuList as $buku) {
            if ($buku->stok_tersedia < 1) {
                return redirect()->back()->withErrors(['id_buku' => "Maaf, stok buku '{$buku->judul_buku}' sedang habis dipinjam."]);
            }
        }

        // Cari atau buatkan data siswa otomatis jika belum ada akun
        $nisVirtual = 'SISWA-' . substr(md5(strtolower(trim($validated['nama_siswa'])) . $validated['kelas']), 0, 10);
        $anggota = Anggota::where('nama_lengkap', $validated['nama_siswa'])->first();

        if (!$anggota) {
            $anggota = Anggota::create([
                'nis_nip' => $nisVirtual,
                'nama_lengkap' => $validated['nama_siswa'],
                'kelas_jabatan' => $validated['kelas'],
                'password' => bcrypt('1234567'), // Password otomatis untuk semua siswa: 1234567
                'role' => 'siswa',
                'status_aktif' => 'aktif'
            ]);
        } else {
            // Jika siswa sudah ada, pastikan passwordnya bisa pakai 1234567 dan perbarui kelas jika ada
            $anggota->update([
                'kelas_jabatan' => $validated['kelas'] ?? $anggota->kelas_jabatan
            ]);
        }

        // Ambil ID Petugas default
        $petugasId = session('user_id') && session('user_type') === 'petugas' 
            ? session('user_id') 
            : (Petugas::first()->id_petugas ?? 1);

        // Buat Kode Transaksi unik Jam Pelajaran
        $kodeTrx = 'JP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        // Catat Header Transaksi
        $transaksi = Transaksi::create([
            'kode_transaksi' => $kodeTrx,
            'nis_nip' => $anggota->nis_nip,
            'id_petugas' => $petugasId,
            'tanggal_pinjam' => date('Y-m-d'),
            'tanggal_jatuh_tempo' => date('Y-m-d'), // Wajib kembali hari ini sebelum pulang
            'status' => 'dipinjam',
        ]);

        // Catat Detail Transaksi untuk setiap buku & kurangi stok
        $judulBukuDipinjam = [];
        foreach ($bukuList as $buku) {
            DetailTransaksi::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'id_buku' => $buku->id_buku,
                'jumlah' => 1
            ]);
            $buku->decrement('stok_tersedia', 1);
            $judulBukuDipinjam[] = "'{$buku->judul_buku}'";
        }

        $daftarJudul = implode(', ', $judulBukuDipinjam);
        $totalBuku = count($bukuList);

        return redirect()->back()->with(
            'success', 
            "Berhasil meminjam {$totalBuku} buku ({$daftarJudul}) untuk an. {$validated['nama_siswa']} ({$validated['kelas']}). Harap kembalikan buku sebelum pulang sekolah."
        );
    }
    public function index()
    {
        // Wajib login terlebih dahulu untuk mengakses dashboard petugas
        if (!session()->has('user_id')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengakses Dashboard Petugas.');
        }

        // Jika yang login adalah siswa, arahkan langsung ke halaman portal siswa
        if (session('user_type') === 'siswa') {
            return redirect()->route('siswa.dashboard');
        }

        $pengaturan = Pengaturan::first() ?? (object)[
            'id_pengaturan' => 1,
            'lama_pinjam_hari' => 7,
            'denda_per_hari' => 500
        ];

        $bukuList = Buku::all();
        $anggotaList = Anggota::all();
        $petugasList = Petugas::all();
        $transaksiList = Transaksi::with(['anggota', 'petugas', 'detailTransaksi.buku'])->latest()->get();
        $kasusList = BukuHilang::with(['transaksi', 'buku'])->latest()->get();

        return view('perpus.index', compact(
            'pengaturan',
            'bukuList',
            'anggotaList',
            'petugasList',
            'transaksiList',
            'kasusList'
        ));
    }

    /**
     * Halaman Khusus Portal Siswa (Terpisah Sepenuhnya dari Petugas)
     */
    public function siswaDashboard()
    {
        // Pastikan ada sesi siswa, jika belum ada set default simulasi siswa pertama
        $nisSiswa = session('user_nis');
        if (!$nisSiswa) {
            $siswaFirst = Anggota::where('role', 'siswa')->first();
            if ($siswaFirst) {
                session([
                    'user_id' => $siswaFirst->nis_nip,
                    'user_name' => $siswaFirst->nama_lengkap,
                    'user_nis' => $siswaFirst->nis_nip,
                    'user_kelas' => $siswaFirst->kelas_jabatan,
                    'user_role' => 'siswa',
                    'user_type' => 'siswa',
                    'user_avatar' => $siswaFirst->foto ?: 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100'
                ]);
                $nisSiswa = $siswaFirst->nis_nip;
            }
        }

        $siswa = Anggota::where('nis_nip', $nisSiswa)->first();

        // Sinkronkan foto profil dari database ke session
        if ($siswa && !empty($siswa->foto)) {
            session(['user_avatar' => $siswa->foto]);
        }
        $bukuList = Buku::where('stok_tersedia', '>', 0)->get(); // Buku yang tersedia dibaca
        
        // Riwayat peminjaman khusus siswa ini
        $riwayatPinjam = Transaksi::with(['detailTransaksi.buku'])
            ->where('nis_nip', $nisSiswa)
            ->latest()
            ->get();

        return view('perpus.siswa-dashboard', compact('siswa', 'bukuList', 'riwayatPinjam'));
    }

    /**
     * Update foto profil siswa.
     */
    public function updateFotoSiswa(Request $request)
    {
        $nisSiswa = session('user_nis');
        $siswa = Anggota::where('nis_nip', $nisSiswa)->where('role', 'siswa')->first();

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Sesi siswa tidak ditemukan. Silakan login ulang.');
        }

        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto.required' => 'Pilih foto profil terlebih dahulu.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        if (!\Illuminate\Support\Facades\Schema::hasColumn('anggota', 'foto')) {
            return redirect()->route('siswa.dashboard')->with('error', 'Kolom foto belum ada di database. Jalankan: php artisan migrate (atau SQL: ALTER TABLE anggota ADD COLUMN foto VARCHAR(255) NULL AFTER status_aktif;).');
        }

        $path = $request->file('foto')->store('avatars', 'public');

        // Hapus foto lama jika ada (dan file lokal)
        if (!empty($siswa->foto) && str_starts_with($siswa->foto, '/storage/')) {
            $old = str_replace('/storage/', '', $siswa->foto);
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($old)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($old);
            }
        }

        $fotoUrl = '/storage/' . $path;
        $siswa->foto = $fotoUrl;
        $siswa->save();

        session(['user_avatar' => $fotoUrl]);

        return redirect()->route('siswa.dashboard')->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Ubah Password Siswa
     */
    public function updatePasswordSiswa(Request $request)
    {
        $nis = session('user_nis');
        $siswa = $nis ? Anggota::where('nis_nip', $nis)->first() : null;
        if (!$siswa) {
            return redirect()->route('login')->withErrors(['login_error' => 'Silakan login terlebih dahulu.']);
        }

        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6|confirmed',
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $lamaValid = \Illuminate\Support\Facades\Hash::check($request->password_lama, $siswa->password)
            || $request->password_lama === '1234567'
            || $request->password_lama === $siswa->nis_nip;

        if (!$lamaValid) {
            return redirect()->route('siswa.dashboard')->with('error', 'Password lama tidak sesuai.');
        }

        $siswa->password = bcrypt($request->password_baru);
        $siswa->save();

        return redirect()->route('siswa.dashboard')->with('success', 'Password berhasil diperbarui.');
    }

    /**
     * Endpoint Pencarian Buku via AJAX Live Search
     */
    public function searchBukuAjax(Request $request)
    {
        $query = $request->get('q', '');
        $kategori = $request->get('kategori', '');
        $status = $request->get('status', '');
        $rak = $request->get('rak', '');
        $tahunBos = $request->get('tahun_bos', '');

        $buku = Buku::query();

        if (!empty($query)) {
            $buku->where(function ($q) use ($query) {
                $q->where('judul_buku', 'LIKE', "%{$query}%")
                  ->orWhere('penulis', 'LIKE', "%{$query}%")
                  ->orWhere('isbn', 'LIKE', "%{$query}%")
                  ->orWhere('kode_barcode', 'LIKE', "%{$query}%")
                  ->orWhere('penerbit', 'LIKE', "%{$query}%");
            });
        }

        if (!empty($kategori)) {
            $buku->where('kategori', $kategori);
        }

        if (!empty($rak)) {
            $buku->where('lokasi_rak', $rak);
        }

        if (!empty($tahunBos)) {
            $buku->where('tahun_anggaran_bos', $tahunBos);
        }

        if ($status === 'Tersedia') {
            $buku->where('stok_tersedia', '>', 0);
        } elseif ($status === 'Habis') {
            $buku->where('stok_tersedia', '<=', 0);
        }

        $results = $buku->orderBy('judul_buku', 'asc')->get();

        return response()->json([
            'status' => 'success',
            'count' => $results->count(),
            'data' => $results
        ]);
    }

    /**
     * Simpan Buku Baru
     */
    public function storeBuku(Request $request)
    {
        $validated = $request->validate([
            'judul_buku' => 'required|string|max:255',
            'kode_barcode' => 'required|string|unique:buku,kode_barcode',
            'no_klasifikasi' => 'nullable|string|max:30',
            'isbn' => 'required|string|max:30',
            'penulis' => 'required|string|max:150',
            'penerbit' => 'required|string|max:100',
            'tahun_terbit' => 'required|numeric',
            'kategori' => 'required|string',
            'jenis_koleksi' => 'nullable|string|max:50',
            'lokasi_rak' => 'required|string',
            'stok_total' => 'required|numeric|min:1',
            'cover_img' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'sumber_dana' => 'nullable|string',
            'tahun_anggaran_bos' => 'nullable|string',
            'periode_bos' => 'nullable|string',
        ]);

        $validated['stok_tersedia'] = $validated['stok_total'];
        Buku::create($validated);

        if ($request->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Buku baru berhasil ditambahkan!']);
        }

        return redirect()->back()->with('success', 'Buku baru berhasil ditambahkan!');
    }

    /**
     * Perbarui Data Buku
     */
    public function updateBuku(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'judul_buku' => 'required|string|max:255',
            'kode_barcode' => 'required|string|unique:buku,kode_barcode,' . $buku->id_buku . ',id_buku',
            'no_klasifikasi' => 'nullable|string|max:30',
            'isbn' => 'required|string|max:30',
            'penulis' => 'required|string|max:150',
            'penerbit' => 'required|string|max:100',
            'tahun_terbit' => 'required|numeric',
            'kategori' => 'required|string',
            'jenis_koleksi' => 'nullable|string|max:50',
            'lokasi_rak' => 'required|string',
            'stok_total' => 'required|numeric|min:1',
            'stok_tersedia' => 'required|numeric|min:0|lte:stok_total',
            'cover_img' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'sumber_dana' => 'nullable|string',
            'tahun_anggaran_bos' => 'nullable|string',
            'periode_bos' => 'nullable|string',
        ]);

        $buku->update($validated);

        return redirect()->back()->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Hapus Buku dari Katalog
     */
    public function destroyBuku($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->detailTransaksi()->exists() || BukuHilang::where('id_buku', $buku->id_buku)->exists()) {
            return redirect()->back()->with('error', 'Buku tidak dapat dihapus karena masih memiliki riwayat transaksi atau kasus.');
        }

        $buku->delete();

        return redirect()->back()->with('success', 'Buku berhasil dihapus dari katalog.');
    }

    /**
     * Simpan Petugas Baru
     */
    public function storePetugas(Request $request)
    {
        $validated = $request->validate([
            'nama_petugas' => 'required|string|max:100',
            'username' => 'required|string|unique:petugas,username|max:50',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,petugas',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $validated['status_aktif'] = 'Aktif';
        Petugas::create($validated);

        return redirect()->back()->with('success', 'Petugas baru berhasil ditambahkan!');
    }

    /**
     * Update Data Siswa / Anggota oleh Petugas
     */
    public function updateAnggota(Request $request, $nis)
    {
        $anggota = Anggota::where('nis_nip', $nis)->firstOrFail();

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'kelas_jabatan' => 'required|string|max:50',
            'nomor_kontak' => 'nullable|string|max:20',
        ], [
            'nama_lengkap.required' => 'Nama lengkap siswa wajib diisi!',
            'kelas_jabatan.required' => 'Kelas siswa wajib dipilih!',
        ]);

        $anggota->update($validated);

        return redirect()->back()->with('success', "Data siswa {$anggota->nama_lengkap} berhasil diperbarui!");
    }

    /**
     * Hapus Siswa / Anggota
     */
    public function destroyAnggota($nis)
    {
        $anggota = Anggota::where('nis_nip', $nis)->firstOrFail();
        $nama = $anggota->nama_lengkap;
        $anggota->delete();

        return redirect()->back()->with('success', "Akun siswa '{$nama}' berhasil dihapus dari sistem.");
    }

    /**
     * Update Data Petugas
     */
    public function updatePetugas(Request $request, $id)
    {
        $petugas = Petugas::findOrFail($id);

        $rules = [
            'nama_petugas' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:petugas,username,' . $id . ',id_petugas',
            'role' => 'required|in:admin,petugas',
            'status_aktif' => 'required|in:Aktif,Nonaktif',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'string|min:6';
        }

        $validated = $request->validate($rules);

        if ($request->filled('password')) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $petugas->update($validated);

        return redirect()->back()->with('success', "Data petugas {$petugas->nama_petugas} berhasil diperbarui!");
    }

    /**
     * Hapus Petugas
     */
    public function destroyPetugas($id)
    {
        $petugas = Petugas::findOrFail($id);
        $nama = $petugas->nama_petugas;
        $petugas->delete();

        return redirect()->back()->with('success', "Akun petugas '{$nama}' berhasil dihapus dari sistem.");
    }

    /**
     * Simpan Siswa / Anggota Baru oleh Petugas
     */
    public function storeAnggota(Request $request)
    {
        $validated = $request->validate([
            'nis_nip' => 'required|string|max:30|unique:anggota,nis_nip',
            'nama_lengkap' => 'required|string|max:150',
            'kelas_jabatan' => 'required|string|max:50',
            'nomor_kontak' => 'nullable|string|max:20',
        ], [
            'nis_nip.required' => 'NIS / NISN siswa wajib diisi!',
            'nis_nip.unique' => 'NIS / NISN ini sudah terdaftar!',
            'nama_lengkap.required' => 'Nama lengkap siswa wajib diisi!',
            'kelas_jabatan.required' => 'Kelas siswa wajib dipilih!',
        ]);

        // Sesuai alur: Password otomatis disamakan 1234567 untuk mempermudah login
        $validated['password'] = bcrypt('1234567');
        $validated['role'] = 'siswa';
        $validated['status_aktif'] = 'aktif';

        Anggota::create($validated);

        return redirect()->back()->with(
            'success',
            "Siswa {$validated['nama_lengkap']} berhasil didaftarkan! Username: '{$validated['nama_lengkap']}' & Password: '1234567'."
        );
    }

    /**
     * Simpan Transaksi Sirkulasi Baru
     */
    public function storeTransaksi(Request $request)
    {
        $validated = $request->validate([
            'kode_transaksi' => 'required|string|unique:transaksi,kode_transaksi',
            'nis_nip' => 'required|exists:anggota,nis_nip',
            'id_petugas' => 'required|exists:petugas,id_petugas',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date',
            'buku_items' => 'required|array|min:1',
        ]);

        $trx = Transaksi::create([
            'kode_transaksi' => $validated['kode_transaksi'],
            'nis_nip' => $validated['nis_nip'],
            'id_petugas' => $validated['id_petugas'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
            'status' => 'dipinjam',
        ]);

        foreach ($request->buku_items as $item) {
            DetailTransaksi::create([
                'id_transaksi' => $trx->id_transaksi,
                'id_buku' => $item['id_buku'],
                'jumlah' => $item['jumlah'] ?? 1,
            ]);

            $buku = Buku::find($item['id_buku']);
            if ($buku && $buku->stok_tersedia > 0) {
                $buku->decrement('stok_tersedia', $item['jumlah'] ?? 1);
            }
        }

        return redirect()->back()->with('success', 'Transaksi sirkulasi berhasil disimpan!');
    }

    /**
     * Catat Buku Hilang / Rusak
     */
    public function storeKasus(Request $request)
    {
        $validated = $request->validate([
            'id_transaksi' => 'required|exists:transaksi,id_transaksi',
            'id_buku' => 'required|exists:buku,id_buku',
            'tanggal_laporan' => 'required|date',
            'jenis_kasus' => 'required|in:Hilang,Rusak Berat',
            'biaya_ganti' => 'required|numeric|min:0',
            'status_penyelesaian' => 'required|in:Belum Lunas,Sudah Diganti,Selesai',
            'catatan' => 'nullable|string',
        ]);

        BukuHilang::create($validated);

        return redirect()->back()->with('success', 'Laporan kasus buku hilang/rusak berhasil dicatat!');
    }

    /**
     * Update Status Penyelesaian Kasus Buku Hilang / Rusak
     */
    public function updateStatusKasus(Request $request, $id)
    {
        $kasus = BukuHilang::findOrFail($id);

        $validated = $request->validate([
            'status_penyelesaian' => 'required|in:Belum Lunas,Sudah Diganti,Selesai',
        ]);

        $kasus->update($validated);

        return redirect()->back()->with('success', 'Status kasus berhasil diperbarui.');
    }

    /**
     * Ekspor Laporan Sirkulasi (CSV)
     */
    public function exportLaporanSirkulasi(Request $request)
    {
        $status = $request->query('status');
        $query = Transaksi::with(['anggota', 'detailTransaksi.buku'])->latest('tanggal_pinjam');

        if (in_array($status, ['dipinjam', 'dikembalikan', 'terlambat'], true)) {
            $query->where('status', $status);
        }

        $transaksiList = $query->get();
        $filename = 'laporan-sirkulasi-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($transaksiList) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode Transaksi', 'NIS/NIP', 'Nama Peminjam', 'Kelas', 'Buku', 'Jumlah', 'Tanggal Pinjam', 'Jatuh Tempo', 'Status']);

            foreach ($transaksiList as $trx) {
                $bukuNames = $trx->detailTransaksi->map(fn ($d) => $d->buku->judul_buku ?? 'Buku')->implode('; ');
                $totalBuku = $trx->detailTransaksi->sum('jumlah');
                fputcsv($out, [
                    $trx->kode_transaksi,
                    $trx->nis_nip,
                    $trx->anggota->nama_lengkap ?? 'Umum',
                    $trx->anggota->kelas_jabatan ?? '-',
                    $bukuNames ?: '-',
                    $totalBuku,
                    $trx->tanggal_pinjam,
                    $trx->tanggal_jatuh_tempo,
                    ucfirst($trx->status),
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Proses Pengembalian Buku
     */
    public function kembalikanBuku($id)
    {
        $transaksi = Transaksi::with('detailTransaksi.buku')->findOrFail($id);

        if ($transaksi->status !== 'dikembalikan') {
            $transaksi->update(['status' => 'dikembalikan']);

            // Kembalikan stok buku
            foreach ($transaksi->detailTransaksi as $detail) {
                if ($detail->buku) {
                    $detail->buku->increment('stok_tersedia', $detail->jumlah ?? 1);
                }
            }
        }

        return redirect()->back()->with('success', "Buku pada transaksi {$transaksi->kode_transaksi} berhasil dikembalikan!");
    }

    /**
     * Update Pengaturan Sistem (Kebijakan Sekolah Bebas Denda Uang)
     */
    public function updatePengaturan(Request $request)
    {
        $validated = $request->validate([
            'lama_pinjam_hari' => 'required|numeric|min:1|max:60',
            'max_pinjam_buku' => 'required|numeric|min:1|max:10',
            'sanksi_keterlambatan' => 'required|string|max:150',
            'nama_perpustakaan' => 'required|string|max:150',
            'kepala_perpustakaan' => 'required|string|max:100',
            'nip_kepala' => 'required|string|max:50',
            'jam_layanan' => 'required|string|max:100',
            'tahun_anggaran_bos' => 'nullable|string|max:1000',
        ]);

        $decoded = json_decode($validated['tahun_anggaran_bos'] ?? '', true);
        $tahunAnggaran = collect(is_array($decoded) ? $decoded : [])
            ->map(fn($tahun) => preg_replace('/\D/', '', (string) $tahun))
            ->filter(fn($tahun) => strlen($tahun) === 4 && (int) $tahun >= 2000 && (int) $tahun <= 2100)
            ->unique()
            ->sort()
            ->values()
            ->all();

        if (empty($tahunAnggaran)) {
            return redirect()->back()
                ->withErrors(['tahun_anggaran_bos' => 'Minimal satu Tahun Anggaran BOS harus disimpan.'])
                ->withInput();
        }

        $validated['tahun_anggaran_bos'] = $tahunAnggaran;

        $setting = Pengaturan::first();
        if ($setting) {
            $setting->update($validated);
        } else {
            Pengaturan::create($validated);
        }

        return redirect()->back()->with('success', 'Pengaturan kebijakan perpustakaan sekolah berhasil diperbarui!');
    }

    /**
     * Ambil daftar Tahun Anggaran BOS terbaru untuk dropdown input buku.
     */
    public function tahunAnggaranJson()
    {
        $setting = Pengaturan::first();
        $sumber = ($setting && is_array($setting->tahun_anggaran_bos) && count($setting->tahun_anggaran_bos) > 0)
            ? $setting->tahun_anggaran_bos
            : ['2024', '2025', '2026'];

        $tahun = collect($sumber)
            ->map(fn($item) => (string) $item)
            ->filter(fn($item) => preg_match('/^\d{4}$/', $item) === 1)
            ->unique()
            ->sortDesc()
            ->values()
            ->all();

        return response()->json($tahun);
    }

    /**
     * Ubah Password Petugas yang Sedang Login
     */
    public function updatePasswordPetugas(Request $request)
    {
        $petugasId = session('user_id');
        $petugas = $petugasId ? Petugas::find($petugasId) : null;
        if (!$petugas) {
            return redirect()->route('login')->withErrors(['login_error' => 'Silakan login sebagai petugas terlebih dahulu.']);
        }

        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6|confirmed',
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($request->password_lama, $petugas->password)) {
            return redirect()->back()->with('error', 'Password lama petugas tidak sesuai.');
        }

        $petugas->password = bcrypt($request->password_baru);
        $petugas->save();

        return redirect()->back()->with('success', 'Password petugas berhasil diperbarui.');
    }
}
