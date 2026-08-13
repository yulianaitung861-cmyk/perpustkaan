<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function pinjam(Request $request, $id_buku)
    {
        $idAnggota = session('user_id');

        if (!$idAnggota) {
            return redirect()->route('login')->withErrors(['login_error' => 'Silakan login terlebih dahulu.']);
        }

        $buku = Buku::findOrFail($id_buku);

        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku sedang habis!');
        }

        // Simpan transaksi peminjaman
        Transaksi::create([
            'id_anggota'      => $idAnggota,
            'id_buku'         => $id_buku,
            'tanggal_pinjam'  => Carbon::now()->toDateString(),
            'tanggal_kembali' => Carbon::now()->addDays(7)->toDateString(),
            'status'          => 'Dipinjam',
        ]);

        // Kurangi stok buku
        $buku->decrement('stok');

        return back()->with('success', 'Buku berhasil dipinjam! Batas pengembalian 7 hari.');
    }
}