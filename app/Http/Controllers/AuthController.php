<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Petugas;
use App\Models\Anggota;

class AuthController extends Controller
{
    /**
     * Tampilkan Halaman Login
     */
    public function showLogin()
    {
        // Jika sudah login, redirect langsung ke dashboard
        if (session()->has('user_id')) {
            return redirect()->route('perpus.index');
        }

        return view('auth.login');
    }

    /**
     * Proses Login Multi-Role (Petugas/Admin & Siswa/Anggota)
     */
    public function login(Request $request)
    {
        $role = $request->input('login_type', 'petugas'); // 'petugas' atau 'siswa'

        if ($role === 'petugas') {
            $request->validate([
                'username' => 'required|string',
                'password' => 'required|string',
            ], [
                'username.required' => 'Username petugas wajib diisi!',
                'password.required' => 'Password wajib diisi!',
            ]);

            $petugas = Petugas::where('username', $request->username)->first();

            // Cek password: terlebih dahulu hash bcrypt, lalu plain text
            if (!$petugas) {
                return redirect()->back()
                    ->withInput($request->only('username', 'login_type'))
                    ->withErrors(['login_error' => 'Username petugas tidak ditemukan!']);
            }

            $passwordValid = Hash::check($request->password, $petugas->password)
                || $request->password === $petugas->password;

            if (!$passwordValid) {
                return redirect()->back()
                    ->withInput($request->only('username', 'login_type'))
                    ->withErrors(['login_error' => 'Username atau Password Petugas salah!']);
            }

            if ($petugas->status_aktif !== 'Aktif') {
                return redirect()->back()
                    ->withInput($request->only('username', 'login_type'))
                    ->withErrors(['login_error' => 'Akun petugas ini sedang nonaktif. Hubungi Administrator!']);
            }

            // Simpan sesi autentikasi
            session([
                'user_id' => $petugas->id_petugas,
                'user_name' => $petugas->nama_petugas,
                'user_username' => $petugas->username,
                'user_role' => 'petugas', // Role resmi: petugas perpustakaan
                'user_type' => 'petugas',
                'user_avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100'
            ]);

            return redirect()->route('perpus.index')->with('success', 'Selamat datang kembali, Petugas Perpustakaan ' . $petugas->nama_petugas . '!');
        } else {
            // Login Siswa menggunakan Nama Lengkap (Username) atau NIS/NIP & Password (NISN / Password)
            $request->validate([
                'username_siswa' => 'required|string',
                'password' => 'required|string',
            ], [
                'username_siswa.required' => 'Nama Lengkap atau NIS/NISN Siswa wajib diisi!',
                'password.required' => 'Password / NISN wajib diisi!',
            ]);

            $input = trim($request->username_siswa);
            $anggota = Anggota::where('nama_lengkap', $input)
                ->orWhere('nis_nip', $input)
                ->first();

            // Password siswa: bisa berupa password seragam '1234567', bcrypt, atau NISN / NISN
            $passwordValid = false;
            if ($anggota) {
                // Cek: terlebih dahulu plain text '1234567' atau NISN, lalu hash bcrypt
                if (
                    $request->password === '1234567' || 
                    $request->password === $anggota->nis_nip ||
                    Hash::check($request->password, $anggota->password)
                ) {
                    $passwordValid = true;
                }
            }

            if (!$anggota || !$passwordValid) {
                return redirect()->back()
                    ->withInput($request->only('username_siswa', 'login_type'))
                    ->withErrors(['login_error' => 'Nama Siswa atau Password (NISN) tidak cocok / belum terdaftar!']);
            }

            if ($anggota->status_aktif !== 'aktif') {
                return redirect()->back()
                    ->withInput($request->only('username_siswa', 'login_type'))
                    ->withErrors(['login_error' => 'Status keanggotaan Anda nonaktif. Silakan hubungi petugas perpustakaan!']);
            }

            // Simpan sesi autentikasi siswa
            session([
                'user_id' => $anggota->nis_nip,
                'user_name' => $anggota->nama_lengkap,
                'user_nis' => $anggota->nis_nip,
                'user_kelas' => $anggota->kelas_jabatan,
                'user_role' => 'siswa',
                'user_type' => 'siswa',
                'user_avatar' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100'
            ]);

            // Redirect siswa langsung ke Portal Khusus Siswa
            return redirect()->route('siswa.dashboard')->with('success', 'Selamat datang di Perpustakaan SMKN 1 Metro, ' . $anggota->nama_lengkap . '!');
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar (logout).');
    }
}