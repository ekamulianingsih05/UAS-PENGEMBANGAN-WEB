<?php

namespace App\Http\Controllers;

use App\Models\KeuanganGede;
use Illuminate\Http\Request;

class GedeController extends Controller
{
    // READ: Menampilkan daftar transaksi & ringkasan saldo
    public function index()
    {
        $transaksis = KeuanganGede::orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $totalPemasukan = KeuanganGede::where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = KeuanganGede::where('jenis', 'pengeluaran')->sum('nominal');
        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('gede', compact('transaksis', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
    }

    // CREATE: Menyimpan transaksi baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'required|string|max:255',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string|max:100',
            'nominal' => 'required|integer|min:1',
        ]);

        KeuanganGede::create($validated);

        return redirect()->route('gede.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    // EDIT: Menampilkan halaman yang sama dengan form terisi data yang akan diubah
    public function edit($id)
    {
        $editData = KeuanganGede::findOrFail($id);

        $transaksis = KeuanganGede::orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $totalPemasukan = KeuanganGede::where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = KeuanganGede::where('jenis', 'pengeluaran')->sum('nominal');
        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('gede', compact('transaksis', 'totalPemasukan', 'totalPengeluaran', 'saldo', 'editData'));
    }

    // UPDATE: Memperbarui data transaksi di database
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'required|string|max:255',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string|max:100',
            'nominal' => 'required|integer|min:1',
        ]);

        $transaksi = KeuanganGede::findOrFail($id);
        $transaksi->update($validated);

        return redirect()->route('gede.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    // DELETE: Menghapus data transaksi
    public function destroy($id)
    {
        $transaksi = KeuanganGede::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('gede.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}