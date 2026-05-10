<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Siswa;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::sum('stok');
        $totalPeminjaman = Peminjaman::where('status', 'dipinjam')->count();
        $totalSiswaBaru = Siswa::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $recentActivity = Peminjaman::with(['siswa', 'buku'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalBuku',
            'totalPeminjaman',
            'totalSiswaBaru',
            'recentActivity'
        ));
    }
}
