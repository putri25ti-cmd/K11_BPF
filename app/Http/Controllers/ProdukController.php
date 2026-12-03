<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $data_produk = Produk::latest()->paginate(10);
        return view('admin.produk.index', compact('data_produk'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'kategori'    => 'required|string',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer',
            'deskripsi'   => 'nullable|string',
        ]);

        $input = $request->all();

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama_foto = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/produk'), $nama_foto);
            $input['foto'] = $nama_foto;
        }

        Produk::create($input);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(Produk $produk)
    {
        $produkTerkait = Produk::where('id', '!=', $produk->id)
            ->when(!empty($produk->kategori), function ($query) use ($produk) {
                $query->where('kategori', $produk->kategori);
            })
            ->latest()
            ->limit(4)
            ->get();

        return view('frontend.produk-detail', compact('produk', 'produkTerkait'));
    }

    public function edit(Produk $produk)
    {
        return view('admin.produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'kategori'    => 'required|string',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer',
            'deskripsi'   => 'nullable|string',
        ]);

        $input = $request->all();

        if ($request->hasFile('foto')) {
            if ($produk->foto && file_exists(public_path('storage/produk/' . $produk->foto))) {
                unlink(public_path('storage/produk/' . $produk->foto));
            }

            $file = $request->file('foto');
            $nama_foto = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/produk'), $nama_foto);
            $input['foto'] = $nama_foto;
        }

        $produk->update($input);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->foto && file_exists(public_path('storage/produk/' . $produk->foto))) {
            unlink(public_path('storage/produk/' . $produk->foto));
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus!');
    }
}
