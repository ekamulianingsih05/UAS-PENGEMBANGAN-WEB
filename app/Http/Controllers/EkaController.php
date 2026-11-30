<?php

namespace App\Http\Controllers;

use App\Models\SkincareEka;
use Illuminate\Http\Request;

class EkaController extends Controller
{
    /**
     * Menampilkan daftar produk skincare (Read)
     */
    public function index(Request $request)
    {
        $query = SkincareEka::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('merek', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
        }

        $produks = $query->latest()->get();

        return view('Eka', compact('produks'));
    }

    /**
     * Menyimpan produk skincare baru (Create)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:150',
            'merek'       => 'required|string|max:100',
            'kategori'    => 'required|string|max:50',
            'harga'       => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
        ]);

        SkincareEka::create($validated);

        return redirect()->route('eka.index')
            ->with('success', 'Produk skincare berhasil ditambahkan!');
    }

    /**
     * Memperbarui data produk skincare (Update)
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:150',
            'merek'       => 'required|string|max:100',
            'kategori'    => 'required|string|max:50',
            'harga'       => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
        ]);

        $produk = SkincareEka::findOrFail($id);
        $produk->update($validated);

        return redirect()->route('eka.index')
            ->with('success', 'Data produk skincare berhasil diperbarui!');
    }

    /**
     * Menghapus produk skincare (Delete)
     */
    public function destroy($id)
    {
        $produk = SkincareEka::findOrFail($id);
        $produk->delete();

        return redirect()->route('eka.index')
            ->with('success', 'Produk skincare berhasil dihapus!');
    }
}