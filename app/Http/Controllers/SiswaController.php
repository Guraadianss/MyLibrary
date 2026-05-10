<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::orderBy('nama')->paginate(10);
        return view('siswas.index', compact('siswas'));
    }

    public function create()
    {
        return view('siswas.tambahsiswa');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|unique:siswas,nis',
            'kelas' => 'required|string|in:X,XI,XII',
            'jurusan' => 'required|string|in:Pengembangan Perangkat Lunak dan Gim,Desain Komunikasi Visual,Teknik Jaringan dan Komputer,Bisnis Digital',
        ]);

        Siswa::create($request->only(['nama', 'nis', 'kelas', 'jurusan']));

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function edit(Siswa $siswa)
    {
        return view('siswas.editsiswa', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|unique:siswas,nis,' . $siswa->id,
            'kelas' => 'required|string|in:X,XI,XII',
            'jurusan' => 'required|string|in:Pengembangan Perangkat Lunak dan Gim,Desain Komunikasi Visual,Teknik Jaringan dan Komputer,Bisnis Digital',
        ]);

        $siswa->update($request->only(['nama', 'nis', 'kelas', 'jurusan']));

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus!');
    }
}
