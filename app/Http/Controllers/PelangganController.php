<?php
namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data_pelanggan = Pelanggan::with('user')->paginate(10);

        return view('admin.pelanggan.index', compact('data_pelanggan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'nomor_hp' => 'required|string|max:15',
            'role'     => 'required|in:pelanggan,teknisi,karyawan',
            'status'   => 'required|in:Aktif,Nonaktif',
        ]);

        DB::transaction(function () use ($request) {
            // 1. Simpan data akun ke tabel 'users'
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => $request->role,
            ]);

            Pelanggan::create([
                'user_id'  => $user->id,
                'nomor_hp' => $request->nomor_hp,
                'status'   => $request->status,
            ]);
        });

        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pelanggan $pelanggan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pelanggan $pelanggan)
    {
        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $pelanggan = Pelanggan::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $pelanggan->user_id,
            'nomor_hp' => 'required|string|max:15',
            'role'     => 'required|in:pelanggan,teknisi,karyawan',
            'status'   => 'required|in:Aktif,Nonaktif',
        ]);

        DB::transaction(function () use ($request, $pelanggan) {
            $userData = [
                'name'  => $request->name,
                'email' => $request->email,
                'role'  => $request->role,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $pelanggan->user->update($userData);

            $pelanggan->update([
                'nomor_hp' => $request->nomor_hp,
                'status'   => $request->status,
            ]);
        });

        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pelanggan $pelanggan)
    {
        DB::transaction(function () use ($pelanggan) {
            // Hapus user terkait jika ada
            if ($pelanggan->user) {
                $pelanggan->user->delete();
            }
            // Hapus data pelanggannya
            $pelanggan->delete();
        });

        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus!');
    }
}
