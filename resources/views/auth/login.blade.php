<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Galih Perpustakaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-background text-text font-sans antialiased flex items-center justify-center min-h-full py-12 px-6 relative overflow-x-hidden overflow-y-auto">
    <!-- Abstract Background Decor -->
    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary/5 rounded-full blur-[120px]"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-secondary/10 rounded-full blur-[120px]"></div>

    <div class="w-full max-w-md relative z-10">
        <div class="glass-warm p-8 lg:p-12 rounded-xl lg:rounded-2xl shadow-2xl border-white/60">
            <div class="flex flex-col items-center mb-8 lg:mb-12">
                <div
                    class="w-16 h-16 lg:w-20 lg:h-20 bg-primary rounded-lg flex items-center justify-center mb-6 shadow-2xl shadow-primary/30 rotate-3 hover:rotate-0 transition-transform duration-500">
                    <svg class="w-10 h-10 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                </div>
                <h1 class="text-2xl lg:text-3xl font-black tracking-tighter text-center uppercase">Galih <span
                        class="text-primary italic">Perpustakaan</span></h1>
                <p
                    class="text-[9px] lg:text-[11px] font-bold opacity-40 mt-2 lg:mt-3 uppercase tracking-[0.2em] lg:tracking-[0.3em]">
                    Administrator Access</p>
            </div>

            @if(session('success'))
                <div
                    class="mb-6 p-4 rounded-2xl bg-green-500/10 border border-green-500/20 text-green-700 text-sm font-bold text-center">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-700 text-sm font-bold">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-8">
                @csrf
                <div class="space-y-2">
                    <label for="email"
                        class="block text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Email
                        Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        class="w-full bg-white/50 border-2 border-primary/5 rounded-2xl px-6 py-4 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-sm"
                        placeholder="admin@gmail.com">
                </div>

                <div class="space-y-2">
                    <label for="password"
                        class="block text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full bg-white/50 border-2 border-primary/5 rounded-2xl px-6 py-4 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-sm"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="checkbox" name="remember"
                            class="w-5 h-5 rounded-lg border-2 border-primary/20 text-primary focus:ring-primary/20 transition-all">
                        <span
                            class="text-[11px] font-bold opacity-60 group-hover:opacity-100 transition-opacity uppercase tracking-wider">Ingat
                            Sesi</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full bg-primary text-accent font-black py-5 rounded-2xl shadow-xl shadow-primary/20 hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 uppercase tracking-widest text-xs">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-12 pt-8 border-t border-primary/5">
                <p class="text-center text-[15px] font-bold opacity-40 uppercase tracking-wider">
                    <a href="{{ route('register') }}"
                        class="text-primary font-black hover:underline underline-offset-4">Buat Akun Baru</a>
                </p>
            </div>
        </div>
        <p class="text-[9px] text-center opacity-30 mt-10 uppercase tracking-[0.5em] font-black">&copy; 2026 Galih Perpustakaan</p>
    </div>
</body>

</html>