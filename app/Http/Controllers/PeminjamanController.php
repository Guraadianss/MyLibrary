<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\Buku;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['siswa', 'buku'])
            ->orderBy('tanggal_pinjam', 'desc')
            ->paginate(10);

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        $bukus = Buku::where('stok', '>', 0)->orderBy('judul')->get();

        return view('peminjaman.create', compact('siswas', 'bukus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku tidak tersedia!');
        }

        Peminjaman::create([
            'siswa_id' => $request->siswa_id,
            'buku_id' => $request->buku_id,
            'user_id' => auth()->id(),
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
            'status' => 'dipinjam'
        ]);

        $buku->decrement('stok');

        return redirect()->route('peminjaman.index')
            ->with('success', 'Buku berhasil dipinjam!');
    }

    public function returnBook(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan!');
        }

        return view('peminjaman.return', compact('peminjaman'));
    }

    public function processReturn(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan!');
        }

        $tanggalKembali = $request->tanggal_kembali ?? now();
        $denda = 0;

        $tglJatuhTempo = \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo);
        $tglKembaliParsed = \Carbon\Carbon::parse($tanggalKembali);

        if ($tglKembaliParsed->gt($tglJatuhTempo)) {
            $hariTelat = $tglKembaliParsed->diffInDays($tglJatuhTempo);
            $denda = $hariTelat * 1000; // Denda Rp 1.000 per hari keterlambatan
        }

        $peminjaman->update([
            'tanggal_kembali' => $tanggalKembali,
            'status' => 'dikembalikan',
            'denda' => $denda
        ]);

        $peminjaman->buku->increment('stok');

        return redirect()->route('peminjaman.index')
            ->with('success', 'Buku berhasil dikembalikan!');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dipinjam') {
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
