<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // READ: Menampilkan semua produk & pencarian
    public function index(Request $request)
    {
        $keyword = $request->input('search');
        
        $produk = Produk::when($keyword, function ($query, $keyword) {
            return $query->where('nama_produk', 'like', "%{$keyword}%")
                         ->orWhere('merek', 'like', "%{$keyword}%");
        })->orderBy('id', 'desc')->get();

        return view('produks.index', compact('produks'));
    }

    // STORE: Menyimpan produk baru (bisa untuk handle modal tambah)
    public function store(Request $request, Produk $produk)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:100',
            'merek'       => 'required|string|max:100',
            'harga'       => 'required|integer|min:0',
            'warna'       => 'required|string|max:50',
            'ukuran'      => 'required|string|max:20',
            'stok'        => 'required|integer|min:0',
            'berat'       => 'required|integer|min:0',
        ]);

        $produk->create($request->all());

        return redirect()->route('produks.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    // UPDATE: Memperbarui data produk
    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:100',
            'merek'       => 'required|string|max:100',
            'harga'       => 'required|integer|min:0',
            'warna'       => 'required|string|max:50',
            'ukuran'      => 'required|string|max:20',
            'stok'        => 'required|integer|min:0',
            'berat'       => 'required|integer|min:0',
        ]);

        $produk->update($request->all());

        return redirect()->route('produks.index')->with('success', 'Produk berhasil diperbarui.');
    }

    // DESTROY: Menghapus produk
    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect()->route('produks.index')->with('success', 'Produk berhasil dihapus.');
    }
}