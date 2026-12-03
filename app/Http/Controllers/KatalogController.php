<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KatalogController extends Controller
{
    private function resolveTableName(): ?string
    {
        if (Schema::hasTable('produk')) {
            return 'produk';
        }

        if (Schema::hasTable('produks')) {
            return 'produks';
        }

        return null;
    }

    private function getProdukQuery()
    {
        if (class_exists(Produk::class)) {
            $table = $this->resolveTableName();
            return $table ? Produk::query()->from($table) : Produk::query();
        }

        $table = $this->resolveTableName();
        return $table ? DB::table($table) : null;
    }

    public function index(Request $request)
    {
        $query = $this->getProdukQuery();

        if (!$query) {
            return view('frontend.katalog', [
                'produks' => new LengthAwarePaginator([], 0, 12),
            ]);
        }

        $table = $this->resolveTableName();
        $hasDeskripsi = $table ? Schema::hasColumn($table, 'deskripsi') : false;

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search, $hasDeskripsi) {
                $q->where('nama_produk', 'like', '%' . $search . '%')
                    ->orWhere('kategori', 'like', '%' . $search . '%');

                if ($hasDeskripsi) {
                    $q->orWhere('deskripsi', 'like', '%' . $search . '%');
                }
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        $produks = $query->orderByDesc('id')->paginate(12)->withQueryString();

        return view('frontend.katalog', compact('produks'));
    }

    public function show($id)
    {
        $query = $this->getProdukQuery();

        if (!$query) {
            abort(404);
        }

        $produk = (clone $query)->where('id', $id)->firstOrFail();

        $produkTerkait = (clone $query)
            ->where('id', '!=', $produk->id)
            ->when(!empty($produk->kategori), function ($q) use ($produk) {
                $q->where('kategori', $produk->kategori);
            })
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        return view('frontend.produk-detail', compact('produk', 'produkTerkait'));
    }
}
