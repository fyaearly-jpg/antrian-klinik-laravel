<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;  // <-- TAMBAHKAN BARIS INI
use App\Models\Petugas; // <-- TAMBAHKAN BARIS INI
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ... (kode fungsi lainnya biarkan saja di bawah sini)
    public function landing()
    {
        return view('landing');
    }

    public function showLogin()
    {
        return view('login');
    }

    public function showRegister()
    {
        return view('register');
    }

    // Fungsi baru untuk memproses form pendaftaran
    public function prosesRegister(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|email',
            'password' => 'required|min:6'
        ]);

        $role = $request->role;

        // Memisahkan penyimpanan data berdasarkan pilihan dropdown
        if ($role === 'user') {
            Pasien::create([
                'nama_pasien' => $request->nama,
                'email'       => $request->email,
                'password'    => bcrypt($request->password),
                'role'        => 'user' // Disimpan sebagai user
            ]);
        } else {
            Petugas::create([
                'nama_lengkap' => $request->nama,
                'email'        => $request->email,
                'password'     => bcrypt($request->password),
                'role'         => $role
            ]);
        }

        return redirect('/login')->with('success', 'Akun User berhasil dibuat! Silakan masuk.');
    }

    public function prosesLogin(Request $request)
    {
        // 1. Validasi input form
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        // 2. Cek apakah yang login adalah User (tabel pasiens)
        $user = Pasien::where('email', $request->email)->first();
        if ($user && Hash::check($request->password, $user->password)) {
            return redirect('/dashboard_pasien'); // Nanti bisa diganti dengan dashboard user sungguhan
        }

        // 3. Cek apakah yang login adalah Petugas/Admin (tabel petugas)
        $petugas = Petugas::where('email', $request->email)->first();
        if ($petugas && Hash::check($request->password, $petugas->password)) {
            if ($petugas->role == 'admin' || $petugas->role == 'super_admin') {
                return redirect('/dashboard_admin');
            } else {
                return redirect('/dashboard_petugas');
            }
        }

        // 4. Jika email tidak ditemukan atau password salah
        return back()->with('error', 'Email atau Password salah!');
    }
}