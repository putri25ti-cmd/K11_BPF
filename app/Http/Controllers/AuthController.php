<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    public function index() // Menampilkan halaman login; jika sudah login langsung arahkan sesuai role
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

    public function login(Request $request) // Memproses autentikasi login dan mengarahkan user ke halaman sesuai role
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Regenerasi session ID untuk keamanan setelah login berhasil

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

    public function logout(Request $request) // Mengakhiri sesi login, menghapus session, dan memperbarui CSRF token
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showRegister() // Menampilkan halaman registrasi; jika sudah login langsung arahkan sesuai role
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'karyawan' || Auth::user()->role === 'teknisi') {
                return redirect()->route('dashboard');
            }
            return redirect()->route('home');
        }

        return view('auth.register');
    }

    public function register(Request $request) // Memvalidasi pendaftaran akun baru, membuat data User & Pelanggan, lalu ke halaman login
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'nomor_hp' => 'required|string|max:20', // 'confirmed' akan otomatis mengecek input 'password_confirmation'
        ]);

        // Simpan akun baru ke tabel users dengan role default pelanggan
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pelanggan',
        ]);

        // Pastikan akun baru juga punya baris pelanggan dengan user_id miliknya sendiri
        if (Schema::hasTable('pelanggan')) {
            $pelangganColumns = Schema::getColumnListing('pelanggan');
            $nomorHpInput = trim((string) ($request->input('nomor_hp') ?? $request->input('no_wa') ?? $request->input('phone') ?? '-'));

            $pelangganData = [];
            if (in_array('user_id', $pelangganColumns, true)) {
                $pelangganData['user_id'] = $user->id;
            }
            if (in_array('nomor_hp', $pelangganColumns, true)) {
                $pelangganData['nomor_hp'] = $nomorHpInput !== '' ? $nomorHpInput : '-';
            }
            if (in_array('status', $pelangganColumns, true)) {
                $pelangganData['status'] = 'Aktif';
            }

            if (!empty($pelangganData)) {
                Pelanggan::create($pelangganData);
            }
        }

        // 3. Kembalikan pengguna ke halaman login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Silakan login.');
    }
}
