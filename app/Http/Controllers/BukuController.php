<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class BukuController extends Controller
{
    // ================================
    // TAMPIL DATA + FORM
    // ================================
    public function index()
    {
        $data = Buku::all();
        return view('database.buku', compact('data'));
    }

    // ================================
    // SIMPAN DATA
    // ================================
    public function store(Request $request)
    {
        $request->validate([
            'kode_buku' => 'required|unique:buku,kode_buku',
            'judul' => 'required',
        ]);

        Buku::create([
            'kode_buku' => $request->kode_buku,
            'no_udc' => $request->no_udc,
            'no_reg' => $request->no_reg,
            'judul' => $request->judul,
            'penerbit' => $request->penerbit,
            'pengarang' => $request->pengarang,
            'tahun_terbit' => $request->tahun_terbit,
            'kota_terbit' => $request->kota_terbit,
            'bahasa' => $request->bahasa,
            'edisi' => $request->edisi,
            'deskripsi' => $request->deskripsi,
            'isbn' => $request->isbn,
            'jumlah_eksempler' => $request->jumlah_eksempler,
            'subjek_utama' => $request->subjek_utama,
            'subjek_tambahan' => $request->subjek_tambahan,
        ]);

        return redirect('/buku')->with('success', 'Data buku berhasil disimpan');
    }

    // ================================
    // UPDATE DATA
    // ================================
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'kode_buku' => 'required|unique:buku,kode_buku,' . $id,
            'judul' => 'required',
        ]);

        $buku->update([
            'kode_buku' => $request->kode_buku,
            'no_udc' => $request->no_udc,
            'no_reg' => $request->no_reg,
            'judul' => $request->judul,
            'penerbit' => $request->penerbit,
            'pengarang' => $request->pengarang,
            'tahun_terbit' => $request->tahun_terbit,
            'kota_terbit' => $request->kota_terbit,
            'bahasa' => $request->bahasa,
            'edisi' => $request->edisi,
            'deskripsi' => $request->deskripsi,
            'isbn' => $request->isbn,
            'jumlah_eksempler' => $request->jumlah_eksempler,
            'subjek_utama' => $request->subjek_utama,
            'subjek_tambahan' => $request->subjek_tambahan,
        ]);

        return redirect('/buku')->with('success', 'Data buku berhasil diupdate');
    }

    // ================================
    // HAPUS DATA
    // ================================
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect('/buku')->with('success', 'Data buku berhasil dihapus');
    }

    // ================================
    // LAPORAN
    // ================================
    public function laporan()
    {
        $data = Buku::all();
        return view('laporan.buku', compact('data'));
    }
}

