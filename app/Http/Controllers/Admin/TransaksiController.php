<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Buku;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with(['anggota', 'buku'])->latest('id_transaksi')->paginate(10);
        return view('admin.transaksi.index', compact('transaksi'));
    }

    public function kembalikan($id_transaksi)
    {
        $transaksi = Transaksi::findOrFail($id_transaksi);

        if ($transaksi->status === 'Kembali') {
            return back()->with('error', 'Buku ini sudah dikembalikan.');
        }

        $transaksi->update(['status' => 'Kembali']);

        // Kembalikan stok buku
        $buku = Buku::find($transaksi->id_buku);
        if ($buku) {
            $buku->increment('stok');
        }

        return back()->with('success', 'Buku berhasil dikembalikan dan stok telah bertambah!');
    }
}