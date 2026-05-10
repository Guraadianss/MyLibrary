@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <div class="max-w-4xl mx-auto py-6 lg:py-10">
        <div class="glass-warm p-8 lg:p-16 rounded-[2.5rem] lg:rounded-[4rem] border-white/60">
            <div class="mb-10 lg:mb-16">
                <h3 class="text-xl lg:text-3xl font-black tracking-tight uppercase">Tambah <span
                        class="text-primary italic">Buku</span></h3>
                <p
                    class="text-[9px] lg:text-[11px] font-bold opacity-40 uppercase tracking-[0.2em] lg:tracking-[0.3em] mt-2 lg:mt-3">
                    Lengkapi Informasi Buku Baru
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

            <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data" class="space-y-12">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="md:col-span-2 space-y-2">
                        <label for="judul"
                            class="block text-[10px] lg:text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Judul
                            Buku</label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required
                            class="w-full bg-white/50 border-2 border-primary/5 rounded-xl lg:rounded-[1.5rem] px-6 lg:px-8 py-4 lg:py-5 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-xs lg:text-sm"
                            placeholder="Masukkan judul buku">
                    </div>

                    <div class="space-y-2">
                        <label for="penulis"
                            class="block text-[10px] lg:text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Penulis</label>
                        <input type="text" id="penulis" name="penulis" value="{{ old('penulis') }}" required
                            class="w-full bg-white/50 border-2 border-primary/5 rounded-xl lg:rounded-[1.5rem] px-6 lg:px-8 py-4 lg:py-5 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-xs lg:text-sm"
                            placeholder="Nama penulis">
                    </div>

                    <div class="space-y-2">
                        <label for="tahun_terbit"
                            class="block text-[10px] lg:text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Tahun
                            Terbit</label>
                        <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit') }}"
                            required min="1900" max="{{ date('Y') }}"
                            class="w-full bg-white/50 border-2 border-primary/5 rounded-xl lg:rounded-[1.5rem] px-6 lg:px-8 py-4 lg:py-5 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-xs lg:text-sm"
                            placeholder="{{ date('Y') }}">
                    </div>

                    <div class="space-y-2">
                        <label for="kategori_id"
                            class="block text-[10px] lg:text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Kategori</label>
                        <select id="kategori_id" name="kategori_id" required
                            class="w-full bg-white/50 border-2 border-primary/5 rounded-xl lg:rounded-[1.5rem] px-6 lg:px-8 py-4 lg:py-5 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-xs lg:text-sm appearance-none">
                            <option value="">— Pilih Kategori —</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="stok"
                            class="block text-[10px] lg:text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Stok</label>
                        <input type="number" id="stok" name="stok" value="{{ old('stok', 1) }}" required min="0"
                            class="w-full bg-white/50 border-2 border-primary/5 rounded-xl lg:rounded-[1.5rem] px-6 lg:px-8 py-4 lg:py-5 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-xs lg:text-sm"
                            placeholder="1">
                    </div>

                    <div class="md:col-span-2 space-y-2">
                        <label for="cover"
                            class="block text-[10px] lg:text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Cover Buku</label>
                        <input type="file" id="cover" name="cover" accept="image/*"
                            class="w-full bg-white/50 border-2 border-primary/5 rounded-xl lg:rounded-[1.5rem] px-6 lg:px-8 py-4 lg:py-5 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-xs lg:text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                        <p class="text-[9px] lg:text-[10px] text-text/40 ml-1 mt-1">Format: JPG, PNG, GIF. Maks: 2MB</p>
                    </div>
                </div>

                <div class="pt-6 lg:pt-10 flex flex-col md:flex-row gap-4 lg:gap-6">
                    <button type="submit"
                        class="flex-[2] bg-primary text-accent font-black py-4 lg:py-6 rounded-xl lg:rounded-2xl shadow-2xl shadow-primary/20 hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 uppercase tracking-widest text-[10px] lg:text-xs">
                        Simpan Buku Baru
                    </button>
                    <a href="{{ route('buku.index') }}"
                        class="flex-1 glass-primary text-primary font-black py-4 lg:py-6 rounded-xl lg:rounded-2xl text-center hover:bg-primary hover:text-accent transition-all duration-300 uppercase tracking-widest text-[10px] flex items-center justify-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection