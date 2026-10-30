<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data_pelanggan = Pelanggan::paginate(10);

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
            'email' => 'required|email|unique:pelanggan,email'
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain!'
        ]);

        Pelanggan::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'peran' => $request->peran,
            'status' => $request->status,
        ]);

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
    public function update(Request $request, Pelanggan $pelanggan)
    {

        $pelanggan->update([
            'nama' => $request->nama,
            'peran' => $request->peran,
            'status' => $request->status,
        ]);

        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus!');
    }
}
