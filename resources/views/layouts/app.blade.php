<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Galih Perpustakaan - @yield('title')</title>
    <link rel="manifest" href="/manifest.json">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <meta name="theme-color" content="#1F2937">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full bg-background text-text font-sans antialiased selection:bg-primary/20 selection:text-primary">
    <div x-data="{ sidebarOpen: false }" class="flex h-full overflow-hidden">
        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 bg-text/40 backdrop-blur-sm z-40 lg:hidden"></div>
        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed lg:static inset-y-0 left-0 w-72 bg-primary text-accent flex-shrink-0 z-50 shadow-2xl overflow-y-auto transition-transform duration-300 ease-in-out">
            <div
                class="sticky top-0 bg-primary z-30 shadow-xl p-8 border-b border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 bg-accent/20 rounded-lg flex items-center justify-center backdrop-blur-sm border border-white/20">
                        <svg class="w-7 h-7 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-extrabold tracking-tight leading-none uppercase">Galih Perpus</h1>
                        <p class="text-[10px] font-bold tracking-[0.2em] opacity-60 uppercase mt-1">Galih Perpustakaan</p>
                    </div>
                </div>
                <!-- Close Mobile Sidebar Button -->
                <button @click="sidebarOpen = false"
                    class="lg:hidden p-2 hover:bg-white/10 rounded-xl transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <nav class="p-6 space-y-2">
                <p class="text-[10px] font-bold uppercase tracking-widest opacity-40 mb-4 px-4">Menu Utama</p>

                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-4 py-3.5 px-5 rounded-lg transition-all duration-300 group {{ Request::is('/') ? 'bg-accent text-primary shadow-lg shadow-black/10' : 'hover:bg-white/10 hover:translate-x-1' }}">
                    <svg class="w-5 h-5 opacity-70 group-hover:opacity-100" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                        </path>
                    </svg>
                    <span class="font-bold text-sm tracking-wide">Dashboard</span>
                </a>

                {{-- Katalog Buku --}}
                <a href="{{ route('buku.index') }}"
                    class="flex items-center gap-4 py-3.5 px-5 rounded-lg transition-all duration-300 group {{ Request::is('buku*') ? 'bg-accent text-primary shadow-lg shadow-black/10' : 'hover:bg-white/10 hover:translate-x-1' }}">
                    <svg class="w-5 h-5 opacity-70 group-hover:opacity-100" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                    <span class="font-bold text-sm tracking-wide">Katalog Buku</span>
                </a>

                {{-- Kategori --}}
                <a href="{{ route('kategori.index') }}"
                    class="flex items-center gap-4 py-3.5 px-5 rounded-lg transition-all duration-300 group {{ Request::is('kategori*') ? 'bg-accent text-primary shadow-lg shadow-black/10' : 'hover:bg-white/10 hover:translate-x-1' }}">
                    <svg class="w-5 h-5 opacity-70 group-hover:opacity-100" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                        </path>
                    </svg>
                    <span class="font-bold text-sm tracking-wide">Kategori</span>
                </a>

                {{-- Transaksi / Peminjaman --}}
                <a href="{{ route('peminjaman.index') }}"
                    class="flex items-center gap-4 py-3.5 px-5 rounded-lg transition-all duration-300 group {{ Request::is('peminjaman*') ? 'bg-accent text-primary shadow-lg shadow-black/10' : 'hover:bg-white/10 hover:translate-x-1' }}">
                    <svg class="w-5 h-5 opacity-70 group-hover:opacity-100" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                    <span class="font-bold text-sm tracking-wide">Transaksi</span>
                </a>

                <p class="text-[10px] font-bold uppercase tracking-widest opacity-40 mt-8 mb-4 px-4">Master Data</p>

                {{-- Data Siswa --}}
                <a href="{{ route('siswa.index') }}"
                    class="flex items-center gap-4 py-3.5 px-5 rounded-lg transition-all duration-300 group {{ Request::is('siswa*') ? 'bg-accent text-primary shadow-lg shadow-black/10' : 'hover:bg-white/10 hover:translate-x-1' }}">
                    <svg class="w-5 h-5 opacity-70 group-hover:opacity-100" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    <span class="font-bold text-sm tracking-wide">Data Siswa</span>
                </a>

                {{-- Kelola Users --}}
                <a href="{{ route('user.index') }}"
                    class="flex items-center gap-4 py-3.5 px-5 rounded-lg transition-all duration-300 group {{ Request::is('user*') ? 'bg-accent text-primary shadow-lg shadow-black/10' : 'hover:bg-white/10 hover:translate-x-1' }}">
                    <svg class="w-5 h-5 opacity-70 group-hover:opacity-100" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span class="font-bold text-sm tracking-wide">Kelola User</span>
                </a>
            </nav>

            <div class="mt-auto p-10 border-t border-white/10">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 glass-primary rounded-xl flex items-center justify-center text-xs font-black">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 3)) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-black truncate">{{ Auth::user()->name ?? 'Petugas' }}</p>
                        <p class="text-[10px] font-bold opacity-50 truncate">
                            {{ ucfirst(Auth::user()->role ?? 'admin') }}
                        </p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col relative bg-background overflow-hidden">
            <!-- Header -->
            <header
                class="h-20 lg:h-24 glass-warm sticky top-0 z-10 flex items-center justify-between px-6 lg:px-10 border-b border-primary/10">
                <div class="flex items-center gap-4">
                    <!-- Hamburger Mobile Button -->
                    <button @click="sidebarOpen = true"
                        class="lg:hidden p-2 glass-primary rounded-xl text-primary transition-all active:scale-95">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                    <div>
                        <h2 class="text-lg lg:text-2xl font-black tracking-tight">@yield('title', 'Dashboard')</h2>
                        <p
                            class="hidden sm:block text-[9px] lg:text-[11px] font-bold text-primary/60 uppercase tracking-widest mt-0.5 lg:mt-1">
                            Sistem Perpustakaan Modern
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 lg:gap-6">
                    <button
                        class="w-10 h-10 glass-primary rounded-lg flex items-center justify-center text-primary hover:bg-primary hover:text-accent transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                            </path>
                        </svg>
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="bg-primary text-accent px-4 lg:px-6 py-2.5 lg:py-3 rounded-xl lg:rounded-lg text-[10px] lg:text-xs font-black tracking-widest uppercase hover:scale-105 hover:shadow-xl hover:shadow-primary/20 active:scale-95 transition-all duration-300">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <!-- Scrollable Content -->
            <div class="flex-1 overflow-y-auto p-6 lg:p-12 scroll-smooth">
                {{-- Flash Messages --}}
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-2"
                        class="mb-6 p-4 lg:p-5 rounded-lg bg-blue-500/10 border border-blue-500/20 text-blue-700 text-sm font-bold flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-2"
                        class="mb-6 p-4 lg:p-5 rounded-lg bg-red-500/10 border border-red-500/20 text-red-700 text-sm font-bold flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
    <!-- Alpine.js for Sidebar Toggle -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- SweetAlert2 for Delete Confirmations -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForms = document.querySelectorAll('form[onsubmit*="return confirm"]');
            deleteForms.forEach(form => {
                const onsubmitText = form.getAttribute('onsubmit');
                if (onsubmitText) {
                    // Extract message from confirm('...')
                    const match = onsubmitText.match(/confirm\(['"]([^'"]+)['"]\)/);
                    const message = match ? match[1] : 'Apakah Anda yakin ingin menghapus data ini?';
                    
                    // Remove standard browser confirm
                    form.removeAttribute('onsubmit');
                    
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        Swal.fire({
                            title: 'Konfirmasi Hapus',
                            text: message,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#ef4444',
                            cancelButtonColor: '#9ca3af',
                            confirmButtonText: 'Ya, Hapus!',
                            cancelButtonText: 'Batal',
                            customClass: {
                                popup: 'rounded-[2rem]',
                                confirmButton: 'rounded-xl px-6 py-3 font-bold',
                                cancelButton: 'rounded-xl px-6 py-3 font-bold',
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    });
                }
            });
        });
    </script>
</body>

</html>