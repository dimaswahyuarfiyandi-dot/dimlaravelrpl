<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\Buku;

class PeminjamanController extends Controller
{
    // ================================
    // FORM PELAJAR
    // ================================
    public function index()
    {
        $anggota = Anggota::all();
        $buku = Buku::all();

        return view('transaksi.pelajar', compact('anggota', 'buku'));
    }

    // ================================
    // FORM NON PELAJAR
    // ================================
    public function nonpelajar()
    {
        $anggota = Anggota::all();
        $buku = Buku::all();

        return view('transaksi.nonpelajar', compact('anggota', 'buku'));
    }

    // ================================
    // SIMPAN PEMINJAMAN
    // ================================
    public function store(Request $request)
    {
        $request->validate([
            'no_pinjam' => 'required|unique:peminjaman,no_pinjam',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'no_anggota' => 'required',
            'kode_buku' => 'required',
            'kode_petugas' => 'required',
            'jumlah' => 'required|integer|min:1'
        ]);

        $buku = Buku::where('kode_buku', $request->kode_buku)->first();

        if (!$buku) {
            return back()->with('error', 'Buku tidak ditemukan');
        }

        if ($buku->jumlah_eksempler < $request->jumlah) {
            return back()->with('error', 'Stok buku tidak cukup');
        }

        Peminjaman::create([
            'no_pinjam' => $request->no_pinjam,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'no_anggota' => $request->no_anggota,
            'kode_buku' => $request->kode_buku,
            'kode_petugas' => $request->kode_petugas,
            'jumlah' => $request->jumlah,
            'status' => 'dipinjam',
            'denda' => 0,
            'status_denda' => 'belum'
        ]);

        $buku->decrement('jumlah_eksempler', $request->jumlah);

        return redirect('/laporan/peminjaman')->with('success', 'Data berhasil disimpan');
    }

    // ================================
// FORM EDIT PEMINJAMAN
// ================================
public function edit($id)
{
    $data = Peminjaman::findOrFail($id);
    $anggota = Anggota::all();
    $buku = Buku::all();

    return view('transaksi.edit_peminjaman', compact(
        'data',
        'anggota',
        'buku'
    ));
}

    // ================================
    // UPDATE PEMINJAMAN
    // ================================
    public function update(Request $request, $id)
    {
        $pinjam = Peminjaman::findOrFail($id);

        $pinjam->update([
            'no_pinjam' => $request->no_pinjam,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'no_anggota' => $request->no_anggota,
            'kode_buku' => $request->kode_buku,
            'kode_petugas' => $request->kode_petugas,
            'jumlah' => $request->jumlah,
        ]);

        return back()->with('success', 'Data berhasil diubah');
    }

    // ================================
    // HAPUS PEMINJAMAN
    // ================================
    public function destroy($id)
    {
        $pinjam = Peminjaman::findOrFail($id);

        $buku = Buku::where('kode_buku', $pinjam->kode_buku)->first();

        if ($buku) {
            $buku->increment('jumlah_eksempler', $pinjam->jumlah);
        }

        $pinjam->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }

    // ================================
    // LAPORAN PEMINJAMAN
    // ================================
    public function laporan()
    {
        $data = Peminjaman::with('anggota', 'buku')
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        return view('laporan.peminjaman', compact('data'));
    }

    // ================================
    // LAPORAN DENDA
    // ================================
    public function denda()
    {
        $data = Peminjaman::with('anggota', 'buku')
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        foreach ($data as $d) {

            if ($d->status == 'dipinjam') {

                $today = now()->format('Y-m-d');

                if ($today > $d->tanggal_kembali) {

                    $telat = floor(
                        (strtotime($today) - strtotime($d->tanggal_kembali)) / 86400
                    );

                    $d->denda = $telat * 1000;

                } else {
                    $d->denda = 0;
                }
            }
        }

        return view('laporan.denda', compact('data'));
    }

    // ================================
// CETAK LAPORAN PEMINJAMAN
// ================================
public function cetak()
{
    $data = Peminjaman::with('anggota', 'buku')
        ->orderBy('tanggal_pinjam', 'desc')
        ->get();

    return view('laporan.cetak_peminjaman', compact('data'));
}

    // ================================
    // BAYAR DENDA
    // ================================
    public function bayarDenda($id)
    {
        $data = Peminjaman::findOrFail($id);

        $data->update([
            'status_denda' => 'lunas'
        ]);

        return back()->with('success', 'Denda berhasil dibayar');
    }

    // ================================
    // FORM PENGEMBALIAN
    // ================================
    public function formPengembalian()
    {
        return view('transaksi.pengembalian');
    }

    // ================================
    // PROSES PENGEMBALIAN
    // ================================
    public function pengembalian(Request $request)
    {
        $request->validate([
            'no_pinjam' => 'required',
            'tgl_kembali' => 'required|date'
        ]);

        $pinjam = Peminjaman::where('no_pinjam', $request->no_pinjam)->first();

        if (!$pinjam) {
            return back()->with('error', 'Data tidak ditemukan');
        }

        $tglInput = strtotime($request->tgl_kembali);
        $batas = strtotime($pinjam->tanggal_kembali);

        $terlambat = 0;
        $denda = 0;

        if ($tglInput > $batas) {
            $terlambat = floor(($tglInput - $batas) / 86400);
            $denda = $terlambat * 1000;
        }

        $pinjam->update([
            'status' => 'kembali',
            'denda' => $denda,
            'status_denda' => $denda > 0 ? 'belum' : 'lunas'
        ]);

        $buku = Buku::where('kode_buku', $pinjam->kode_buku)->first();

        if ($buku) {
            $buku->increment('jumlah_eksempler', $pinjam->jumlah);
        }

        return redirect('/laporan/denda')->with('success', 'Pengembalian berhasil');
    }
}