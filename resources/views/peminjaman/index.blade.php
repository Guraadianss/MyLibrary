@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')
    <div class="space-y-6 lg:space-y-10">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div>
                <h3 class="text-lg lg:text-xl font-black tracking-tight">Transaksi Peminjaman</h3>
                <p class="text-[9px] lg:text-[11px] font-bold text-text/40 uppercase tracking-widest mt-1">Total {{ $peminjamans->total() }} Transaksi</p>
            </div>
            <a href="{{ route('peminjaman.create') }}"
                class="bg-primary text-accent px-6 lg:px-8 py-3.5 lg:py-4 rounded-xl lg:rounded-[1.5rem] text-[10px] lg:text-xs font-black tracking-widest uppercase hover:scale-105 hover:shadow-2xl hover:shadow-primary/20 active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 lg:gap-3">
                <svg class="w-4 h-4 lg:w-5 lg:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>Pinjam Buku</span>
            </a>
        </div>

        <div class="glass-warm rounded-[2rem] lg:rounded-[3rem] overflow-hidden">
            <div class="overflow-x-auto scrollbar-hide">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead>
                        <tr class="border-b border-primary/5">
                            <th class="px-6 lg:px-10 py-6 lg:py-8 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/40">No</th>
                            <th class="px-6 lg:px-10 py-6 lg:py-8 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/40">Siswa</th>
                            <th class="px-6 lg:px-10 py-6 lg:py-8 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/40">Buku</th>
                            <th class="px-6 lg:px-10 py-6 lg:py-8 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/40">Tgl Pinjam</th>
                            <th class="px-6 lg:px-10 py-6 lg:py-8 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/40">Jatuh Tempo</th>
                            <th class="px-6 lg:px-10 py-6 lg:py-8 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/40">Tgl Kembali</th>
                            <th class="px-6 lg:px-10 py-6 lg:py-8 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/40">Denda</th>
                            <th class="px-6 lg:px-10 py-6 lg:py-8 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/40">Status</th>
                            <th class="px-6 lg:px-10 py-6 lg:py-8 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/40 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-primary/5">
                        @forelse($peminjamans as $index => $p)
                            <tr class="group hover:bg-primary/5 transition-all duration-300">
                                <td class="px-6 lg:px-10 py-6 lg:py-8">
                                    <span class="text-xs lg:text-sm font-black text-text/40">{{ $peminjamans->firstItem() + $index }}</span>
                                </td>
                                <td class="px-6 lg:px-10 py-6 lg:py-8">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 lg:w-10 lg:h-10 glass-primary rounded-lg lg:rounded-xl flex items-center justify-center text-primary font-black text-[9px] lg:text-[10px]">
                                            {{ strtoupper(substr($p->siswa->nama ?? '-', 0, 1)) }}
                                        </div>
                                        <div>
                                            <h4 class="text-xs lg:text-sm font-black text-text/80">{{ $p->siswa->nama ?? '-' }}</h4>
                                            <p class="text-[9px] font-bold text-text/40">{{ $p->siswa->nis ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 lg:px-10 py-6 lg:py-8">
                                    <p class="text-xs lg:text-sm font-bold text-text/70">{{ $p->buku->judul ?? '-' }}</p>
                                </td>
                                <td class="px-6 lg:px-10 py-6 lg:py-8">
                                    <p class="text-xs font-bold text-text/60">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</p>
                                </td>
                                <td class="px-6 lg:px-10 py-6 lg:py-8">
                                    <p class="text-xs font-bold text-text/60">{{ $p->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->format('d M Y') : '-' }}</p>
                                </td>
                                <td class="px-6 lg:px-10 py-6 lg:py-8">
                                    <p class="text-xs font-bold text-text/60">{{ $p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') : '-' }}</p>
                                </td>
                                <td class="px-6 lg:px-10 py-6 lg:py-8">
                                    <p class="text-xs font-bold {{ $p->denda > 0 ? 'text-red-500' : 'text-text/60' }}">Rp {{ number_format($p->denda, 0, ',', '.') }}</p>
                                </td>
                                <td class="px-6 lg:px-10 py-6 lg:py-8">
                                    <span class="px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider {{ $p->status === 'dipinjam' ? 'bg-secondary/20 text-secondary' : 'bg-blue-500/10 text-blue-600' }}">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                </td>
                                <td class="px-6 lg:px-10 py-6 lg:py-8 text-right">
                                    <div class="flex items-center justify-end gap-2 lg:gap-3 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-all duration-300">
                                        @if($p->status === 'dipinjam')
                                            <a href="{{ route('peminjaman.return', $p) }}"
                                                class="px-3 py-2 lg:px-4 lg:py-2.5 bg-green-500/10 border border-green-500/20 rounded-lg lg:rounded-xl text-blue-600 hover:bg-blue-500 hover:text-white transition-all text-[9px] lg:text-[10px] font-black uppercase tracking-wider">
                                                Kembalikan
                                            </a>
                                        @endif
                                        <form method="POST" action="{{ route('peminjaman.destroy', $p) }}" onsubmit="return confirm('Yakin ingin menghapus data peminjaman ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-8 h-8 lg:w-10 lg:h-10 bg-red-500/10 border border-red-500/20 rounded-lg lg:rounded-xl flex items-center justify-center text-red-500 hover:bg-red-500 hover:text-white transition-all">
                                                <svg class="w-3.5 h-3.5 lg:w-4 lg:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 lg:px-10 py-16 text-center">
                                    <p class="text-sm font-bold text-text/30">Belum ada data peminjaman</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($peminjamans->hasPages())
                <div class="px-6 lg:px-10 py-6 border-t border-primary/5">
                    {{ $peminjamans->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
