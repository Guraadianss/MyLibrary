<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Galih Perpustakaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-background text-text font-sans antialiased flex items-center justify-center min-h-full py-12 px-6 relative overflow-x-hidden overflow-y-auto">
    <!-- Abstract Background Decor -->
    <div class="absolute top-[-15%] right-[-10%] w-[50%] h-[50%] bg-primary/5 rounded-full blur-[150px]"></div>
    <div class="absolute bottom-[-15%] left-[-10%] w-[50%] h-[50%] bg-secondary/10 rounded-full blur-[150px]"></div>

    <div class="w-full max-w-md relative z-10">
        <div class="glass-warm p-8 lg:p-12 rounded-xl lg:rounded-2xl shadow-2xl border-white/60">
            <div class="flex flex-col items-center mb-8 lg:mb-12">
                <div
                    class="w-16 h-16 lg:w-20 lg:h-20 bg-primary rounded-lg flex items-center justify-center mb-6 shadow-2xl shadow-primary/30 -rotate-3 hover:rotate-0 transition-transform duration-500">
                    <svg class="w-10 h-10 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                        </path>
                    </svg>
                </div>
                <h1 class="text-2xl lg:text-3xl font-black tracking-tighter text-center uppercase">Galih <span
                        class="text-primary italic">Perpustakaan</span></h1>
            </div>

            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-700 text-sm font-bold">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <label for="name"
                        class="block text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Full
                        Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        class="w-full bg-white/50 border-2 border-primary/5 rounded-2xl px-6 py-4 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-sm"
                        placeholder="Kadek Galih">
                </div>

                <div class="space-y-2">
                    <label for="email"
                        class="block text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Email
                        Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        class="w-full bg-white/50 border-2 border-primary/5 rounded-2xl px-6 py-4 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-sm"
                        placeholder="name@gmail.com">
                </div>

                <div class="space-y-2">
                    <label for="password"
                        class="block text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full bg-white/50 border-2 border-primary/5 rounded-2xl px-6 py-4 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-sm"
                        placeholder="••••••••">
                </div>

                <div class="space-y-2">
                    <label for="password_confirmation"
                        class="block text-[11px] font-black uppercase tracking-widest text-text/60 ml-1">Konfirmasi
                        Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full bg-white/50 border-2 border-primary/5 rounded-2xl px-6 py-4 focus:outline-none focus:border-primary/30 focus:ring-4 focus:ring-primary/5 transition-all duration-300 font-bold text-sm"
                        placeholder="••••••••">
                </div>

                <div class="pt-6">
                    <button type="submit"
                        class="w-full bg-primary text-accent font-black py-5 rounded-2xl shadow-xl shadow-primary/20 hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 uppercase tracking-widest text-xs">
                        Daftar
                    </button>
                </div>
            </form>

            <div class="mt-12 pt-8 border-t border-primary/5">
                <p class="text-center text-[15px] font-bold opacity-40 uppercase tracking-wider">
                   <a href="{{ route('login') }}"
                        class="text-primary font-black hover:underline underline-offset-4">Saya Sudah Punya Akun</a>
                </p>
            </div>
        </div>
        <p class="text-[9px] text-center opacity-30 mt-10 uppercase tracking-[0.5em] font-black">&copy; 2026 Galih Perpustakaan</p>
    </div>
</body>

</html>