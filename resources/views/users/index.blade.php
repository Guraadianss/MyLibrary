@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
    <div class="space-y-6 lg:space-y-10">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div>
                <h3 class="text-lg lg:text-xl font-black tracking-tight">Kelola User</h3>
                <p class="text-[9px] lg:text-[11px] font-bold text-text/40 uppercase tracking-widest mt-1">Total
                    {{ $users->total() }} User Terdaftar</p>
            </div>
            <a href="{{ route('user.create') }}"
                class="bg-primary text-accent px-6 lg:px-8 py-3.5 lg:py-4 rounded-xl lg:rounded-[1.5rem] text-[10px] lg:text-xs font-black tracking-widest uppercase hover:scale-105 hover:shadow-2xl hover:shadow-primary/20 active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 lg:gap-3">
                <svg class="w-4 h-4 lg:w-5 lg:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>
                </svg>
                <span>Tambah User</span>
            </a>
        </div>

        <div class="glass-warm rounded-[2rem] lg:rounded-[3rem] overflow-hidden">
            <div class="overflow-x-auto scrollbar-hide">
                <table class="w-full text-left border-collapse min-w-[500px]">
                    <thead>
                        <tr class="border-b border-primary/5">
                            <th
                                class="px-6 lg:px-10 py-6 lg:py-8 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/40">
                                No</th>
                            <th
                                class="px-6 lg:px-10 py-6 lg:py-8 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/40">
                                Nama</th>
                            <th
                                class="px-6 lg:px-10 py-6 lg:py-8 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/40">
                                Email</th>
                            <th
                                class="px-6 lg:px-10 py-6 lg:py-8 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/40">
                                Role</th>
                            <th
                                class="px-6 lg:px-10 py-6 lg:py-8 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] text-text/40 text-right">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-primary/5">
                        @forelse($users as $index => $user)
                            <tr class="group hover:bg-primary/5 transition-all duration-300">
                                <td class="px-6 lg:px-10 py-6 lg:py-8">
                                    <span
                                        class="text-xs lg:text-sm font-black text-text/40">{{ $users->firstItem() + $index }}</span>
                                </td>
                                <td class="px-6 lg:px-10 py-6 lg:py-8">
                                    <div class="flex items-center gap-3 lg:gap-4">
                                        <div
                                            class="w-10 h-10 lg:w-12 lg:h-12 glass-primary rounded-xl lg:rounded-2xl flex items-center justify-center text-primary font-black text-[10px] lg:text-xs">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <h4 class="text-xs lg:text-sm font-black text-text/80">{{ $user->name }}</h4>
                                    </div>
                                </td>
                                <td class="px-6 lg:px-10 py-6 lg:py-8">
                                    <p class="text-xs lg:text-sm font-bold text-text/60">{{ $user->email }}</p>
                                </td>
                                <td class="px-6 lg:px-10 py-6 lg:py-8">
                                    <span
                                        class="px-3 py-1.5 rounded-full {{ $user->role === 'admin' ? 'bg-primary/10 text-primary' : 'bg-secondary/20 text-secondary' }} text-[10px] font-black uppercase tracking-wider">{{ ucfirst($user->role) }}</span>
                                </td>
                                <td class="px-6 lg:px-10 py-6 lg:py-8 text-right">
                                    <div
                                        class="flex items-center justify-end gap-2 lg:gap-3 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-all duration-300">
                                        <a href="{{ route('user.edit', $user) }}"
                                            class="w-8 h-8 lg:w-10 lg:h-10 glass-primary rounded-lg lg:rounded-xl flex items-center justify-center text-primary hover:bg-primary hover:text-accent transition-all">
                                            <svg class="w-3.5 h-3.5 lg:w-4 lg:h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg>
                                        </a>
                                        @if($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('user.destroy', $user) }}"
                                                onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="w-8 h-8 lg:w-10 lg:h-10 bg-red-500/10 border border-red-500/20 rounded-lg lg:rounded-xl flex items-center justify-center text-red-500 hover:bg-red-500 hover:text-white transition-all">
                                                    <svg class="w-3.5 h-3.5 lg:w-4 lg:h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 lg:px-10 py-16 text-center">
                                    <p class="text-sm font-bold text-text/30">Belum ada data user</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
                <div class="px-6 lg:px-10 py-6 border-t border-primary/5">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection