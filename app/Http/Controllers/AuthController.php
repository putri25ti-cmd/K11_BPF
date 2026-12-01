<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'karyawan' || Auth::user()->role === 'teknisi') {
                return redirect()->route('dashboard');
            } else {
                return redirect()->route('home');
            }
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // CEK ROLE PENGGUNA UNTUK MENGARAHKAN HALAMAN
            if (Auth::user()->role === 'karyawan' || Auth::user()->role === 'teknisi') {
                // Jika Karyawan/Teknisi, arahkan ke Backend
                return redirect()->intended(route('dashboard'))->with('success', 'Login berhasil!');
            } else {
                // Jika Pelanggan, arahkan ke Frontend (Beranda)
                return redirect()->intended(route('home'))->with('success', 'Login berhasil!');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'nomor_hp' => 'required|string|max:20', // 'confirmed' akan otomatis mengecek input 'password_confirmation'
        ]);

        // 2. Simpan data ke dalam database (tambahkan 'phone')
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pelanggan'
        ]);

        Pelanggan::create([
            'user_id' => $user->id, // Mengambil ID dari user yang baru saja dibuat di atas
            'nomor_hp' => $request->nomor_hp,
            'status' => 'Aktif' // Sesuaikan nilainya dengan opsi ENUM di database kamu ('aktif', 'Aktif', dsb)
        ]);

        // 3. Kembalikan pengguna ke halaman login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Silakan login.');
    }
}
