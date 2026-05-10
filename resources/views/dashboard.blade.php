@extends('layouts.app')

@section('title', 'Dashboard Overview')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-10">
        <!-- Total Books -->
        <div
            class="glass-warm p-8 lg:p-10 rounded-[2rem] lg:rounded-[2.5rem] relative overflow-hidden group hover:scale-[1.02] transition-all duration-500">
            <div
                class="absolute -right-6 -top-6 w-32 h-32 bg-primary/5 rounded-full blur-3xl group-hover:bg-primary/10 transition-all duration-500">
            </div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-primary/40 mb-2">
                        Perpustakaan</p>
                    <h3 class="text-base lg:text-lg font-black text-text/80 mb-4 lg:mb-6">Total Koleksi Buku</h3>
                    <div class="flex items-baseline gap-2">
                        <span
                            class="text-4xl lg:text-5xl font-black text-primary tracking-tighter">{{ number_format($totalBuku) }}</span>
                        <span class="text-[10px] lg:text-xs font-bold text-text/40 tracking-wide uppercase">Eksemplar</span>
                    </div>
                </div>
                <div
                    class="w-12 h-12 lg:w-16 lg:h-16 glass-primary rounded-2xl lg:rounded-3xl flex items-center justify-center text-primary shadow-inner">
                    <svg class="w-6 h-6 lg:w-8 lg:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Active Loans -->
        <div
            class="glass-warm p-8 lg:p-10 rounded-[2rem] lg:rounded-[2.5rem] relative overflow-hidden group hover:scale-[1.02] transition-all duration-500">
            <div
                class="absolute -right-6 -top-6 w-32 h-32 bg-secondary/5 rounded-full blur-3xl group-hover:bg-secondary/10 transition-all duration-500">
            </div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[8px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-secondary/40 mb-2">
                        Transaksi</p>
                    <h3 class="text-base lg:text-lg font-black text-text/80 mb-4 lg:mb-6">Buku Dipinjam</h3>
                    <div class="flex items-baseline gap-2">
                        <span
                            class="text-4xl lg:text-5xl font-black text-secondary tracking-tighter">{{ number_format($totalPeminjaman) }}</span>
                        <span class="text-[10px] lg:text-xs font-bold text-text/40 tracking-wide uppercase">Aktif</span>
                    </div>
                </div>
                <div
                    class="w-12 h-12 lg:w-16 lg:h-16 bg-secondary/10 border border-secondary/20 rounded-2xl lg:rounded-3xl flex items-center justify-center text-secondary shadow-inner backdrop-blur-sm">
                    <svg class="w-6 h-6 lg:w-8 lg:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- New Members -->
        <div
            class="glass-warm p-8 lg:p-10 rounded-[2rem] lg:rounded-[2.5rem] relative overflow-hidden group hover:scale-[1.02] transition-all duration-500">
            <div
                class="absolute -right-6 -top-6 w-32 h-32 bg-text/5 rounded-full blur-3xl group-hover:bg-text/10 transition-all duration-500">
            </div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[8px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/20 mb-2">Keanggotaan
                    </p>
                    <h3 class="text-base lg:text-lg font-black text-text/80 mb-4 lg:mb-6">Anggota Baru</h3>
                    <div class="flex items-baseline gap-2">
                        <span
                            class="text-4xl lg:text-5xl font-black text-text tracking-tighter">{{ number_format($totalSiswaBaru) }}</span>
                        <span class="text-[10px] lg:text-xs font-bold text-text/40 tracking-wide uppercase">Bulan Ini</span>
                    </div>
                </div>
                <div
                    class="w-12 h-12 lg:w-16 lg:h-16 bg-text/5 border border-text/10 rounded-2xl lg:rounded-3xl flex items-center justify-center text-text shadow-inner backdrop-blur-sm">
                    <svg class="w-6 h-6 lg:w-8 lg:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>
@endsection