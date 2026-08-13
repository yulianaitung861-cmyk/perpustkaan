<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung ringkasan data untuk dashboard admin
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();
        $totalTransaksi = Transaksi::count();
        $bukuDipinjam = Transaksi::where('status', 'Dipinjam')->count();

        return view('admin.dashboard', compact('totalBuku', 'totalAnggota', 'totalTransaksi', 'bukuDipinjam'));
    }
}