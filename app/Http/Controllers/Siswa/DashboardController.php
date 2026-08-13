<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $idAnggota = session('user_id');
        
        // Mengambil daftar buku & riwayat peminjaman siswa yang sedang login
        $buku = Buku::latest()->take(5)->get();
        $riwayatPeminjaman = Transaksi::with('buku')
            ->where('id_anggota', $idAnggota)
            ->latest()
            ->get();

        return view('siswa.dashboard', compact('buku', 'riwayatPeminjaman'));
    }
}