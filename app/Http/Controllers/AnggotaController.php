<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    // ===============================
    // TAMPIL DATA
    // ===============================
    public function index()
    {
        $data = Anggota::all();
        return view('database.pelajar', compact('data'));
    }

    // ===============================
    // SIMPAN DATA
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'no_anggota' => 'required|unique:anggota,no_anggota',
            'nama' => 'required',
            'jenis' => 'required'
        ]);

        Anggota::create([
            'no_anggota'      => $request->no_anggota,
            'nim'             => $request->nim,
            'nama'            => $request->nama,
            'ttl'             => $request->ttl,
            'sekolah'         => $request->sekolah,
            'alamat'          => $request->alamat,
            'kode_pos'        => $request->kode_pos,
            'telp1'           => $request->telp1,
            'telp2'           => $request->telp2,
            'tanggal_daftar'  => $request->tanggal_daftar,
            'nama_ortu'       => $request->nama_ortu,
            'alamat_ortu'     => $request->alamat_ortu,
            'telp_ortu'       => $request->telp_ortu,

            // Untuk Non Pelajar
            'pekerjaan'       => $request->pekerjaan,
            'telp'            => $request->telp,

            'jenis'           => $request->jenis,
        ]);

        return redirect()->back()->with('success', 'Data anggota berhasil disimpan.');
    }

    // ===============================
    // UPDATE DATA
    // ===============================
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([
            'no_anggota' => 'required|unique:anggota,no_anggota,' . $id,
            'nama' => 'required',
            'jenis' => 'required'
        ]);

        $anggota->update([
            'no_anggota'      => $request->no_anggota,
            'nim'             => $request->nim,
            'nama'            => $request->nama,
            'ttl'             => $request->ttl,
            'sekolah'         => $request->sekolah,
            'alamat'          => $request->alamat,
            'kode_pos'        => $request->kode_pos,
            'telp1'           => $request->telp1,
            'telp2'           => $request->telp2,
            'tanggal_daftar'  => $request->tanggal_daftar,
            'nama_ortu'       => $request->nama_ortu,
            'alamat_ortu'     => $request->alamat_ortu,
            'telp_ortu'       => $request->telp_ortu,

            // Untuk Non Pelajar
            'pekerjaan'       => $request->pekerjaan,
            'telp'            => $request->telp,

            'jenis'           => $request->jenis,
        ]);

        return redirect()->back()->with('success', 'Data anggota berhasil diupdate.');
    }

    // ===============================
    // HAPUS DATA
    // ===============================
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return redirect()->back()->with('success', 'Data anggota berhasil dihapus.');
    }

    // ===============================
    // LAPORAN
    // ===============================
    public function laporan()
    {
        $data = Anggota::all();
        return view('laporan.anggota', compact('data'));
    }
}