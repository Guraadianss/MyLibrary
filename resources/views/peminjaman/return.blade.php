@extends('layouts.app')

@section('title', 'Pengembalian Buku')

@section('content')
    <div class="max-w-3xl mx-auto py-6 lg:py-10">
        <div class="glass-warm p-8 lg:p-16 rounded-[2.5rem] lg:rounded-[4rem] border-white/60">
            <div class="mb-10 lg:mb-16">
                <h3 class="text-xl lg:text-3xl font-black tracking-tight uppercase">Kembalikan <span
                        class="text-primary italic">Buku</span></h3>
                <p
                    class="text-[9px] lg:text-[11px] font-bold opacity-40 uppercase tracking-[0.2em] lg:tracking-[0.3em] mt-2 lg:mt-3">
                    Proses Pengembalian Buku
                </p>
            </div>

            <div class="mb-10 p-6 lg:p-8 rounded-2xl bg-primary/5 border border-primary/10 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-black uppercase tracking-widest text-text/40">Siswa</span>
                    <span class="text-sm font-black text-text/80">{{ $peminjaman->siswa->nama ?? '-' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-black uppercase tracking-widest text-text/40">Buku</span>
                    <span class="text-sm font-black text-text/80">{{ $peminjaman->buku->judul ?? '-' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-black uppercase tracking-widest text-text/40">Tanggal Pinjam</span>
                    <span
                        class="text-sm font-bold text-text/60">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-black uppercase tracking-widest text-text/40">Jatuh Tempo</span>
                    <span
                        class="text-sm font-bold {{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->isPast() ? 'text-red-500' : 'text-text/60' }}">{{ $peminjaman->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d M Y') : '-' }}</span>
                </div>
            </div>

            <form action="{{ route('peminjaman.processReturn', $peminjaman) }}" method="POST" class="space-y-12">
                @csrf
                <div class="space-y-2">
                    <label for="tanggal_kembali"
                        class="block text-[10px] lg:text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Tanggal
                        Pengembalian</label>
                    <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ date('Y-m-d') }}" required
                        class="w-full bg-white/50 border-2 border-primary/5 rounded-xl lg:rounded-[1.5rem] px-6 lg:px-8 py-4 lg:py-5 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-xs lg:text-sm">
                    <p class="text-[10px] lg:text-[11px] font-bold text-text/40 mt-2 ml-1">* Denda keterlambatan: Rp 1.000 / hari pengembalian setelah jatuh tempo.</p>
                </div>

                <div class="pt-6 lg:pt-10 flex flex-col md:flex-row gap-4 lg:gap-6">
                    <button type="submit"
                        class="flex-[2] bg-green-600 text-white font-black py-4 lg:py-6 rounded-xl lg:rounded-2xl shadow-2xl shadow-green-600/20 hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 uppercase tracking-widest text-[10px] lg:text-xs">
                        Proses Pengembalian
                    </button>
                    <a href="{{ route('peminjaman.index') }}"
                        class="flex-1 glass-primary text-primary font-black py-4 lg:py-6 rounded-xl lg:rounded-2xl text-center hover:bg-primary hover:text-accent transition-all duration-300 uppercase tracking-widest text-[10px] flex items-center justify-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection