@extends('layouts.app')

@section('title', 'Pinjam Buku')

@section('content')
    <div class="max-w-4xl mx-auto py-6 lg:py-10">
        <div class="glass-warm p-8 lg:p-16 rounded-[2.5rem] lg:rounded-[4rem] border-white/60">
            <div class="mb-10 lg:mb-16">
                <h3 class="text-xl lg:text-3xl font-black tracking-tight uppercase">Pinjam <span
                        class="text-primary italic">Buku</span></h3>
                <p
                    class="text-[9px] lg:text-[11px] font-bold opacity-40 uppercase tracking-[0.2em] lg:tracking-[0.3em] mt-2 lg:mt-3">
                    Catat Transaksi Peminjaman Baru
                </p>
            </div>

            @if($errors->any())
                <div class="mb-8 p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-700 text-sm font-bold">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-12">
                @csrf
                <div class="space-y-10">
                    <div class="space-y-2">
                        <label for="siswa_id"
                            class="block text-[10px] lg:text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Nama
                            Siswa</label>
                        <select id="siswa_id" name="siswa_id" required
                            class="w-full bg-white/50 border-2 border-primary/5 rounded-xl lg:rounded-[1.5rem] px-6 lg:px-8 py-4 lg:py-5 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-xs lg:text-sm appearance-none">
                            <option value="">— Pilih Siswa —</option>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->nama }} ({{ $siswa->nis }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="buku_id"
                            class="block text-[10px] lg:text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Buku
                            yang Dipinjam</label>
                        <select id="buku_id" name="buku_id" required
                            class="w-full bg-white/50 border-2 border-primary/5 rounded-xl lg:rounded-[1.5rem] px-6 lg:px-8 py-4 lg:py-5 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-xs lg:text-sm appearance-none">
                            <option value="">— Pilih Buku (Stok Tersedia) —</option>
                            @foreach($bukus as $buku)
                                <option value="{{ $buku->id }}" {{ old('buku_id') == $buku->id ? 'selected' : '' }}>
                                    {{ $buku->judul }} — {{ $buku->penulis }} (Stok: {{ $buku->stok }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="tanggal_pinjam"
                            class="block text-[10px] lg:text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Tanggal
                            Peminjaman</label>
                        <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                            value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required
                            class="w-full bg-white/50 border-2 border-primary/5 rounded-xl lg:rounded-[1.5rem] px-6 lg:px-8 py-4 lg:py-5 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-xs lg:text-sm">
                    </div>

                    <div class="space-y-2">
                        <label for="tanggal_jatuh_tempo"
                            class="block text-[10px] lg:text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Tanggal
                            Jatuh Tempo</label>
                        <input type="date" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo"
                            value="{{ old('tanggal_jatuh_tempo', date('Y-m-d', strtotime('+7 days'))) }}" required
                            class="w-full bg-white/50 border-2 border-primary/5 rounded-xl lg:rounded-[1.5rem] px-6 lg:px-8 py-4 lg:py-5 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-xs lg:text-sm">
                    </div>
                </div>

                <div class="pt-6 lg:pt-10 flex flex-col md:flex-row gap-4 lg:gap-6">
                    <button type="submit"
                        class="flex-[2] bg-primary text-accent font-black py-4 lg:py-6 rounded-xl lg:rounded-2xl shadow-2xl shadow-primary/20 hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 uppercase tracking-widest text-[10px] lg:text-xs">
                        Proses Peminjaman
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