@extends('layouts.user')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-2xl">
    <!-- Account Info -->
    <div class="glass-card rounded-3xl p-6 mb-6 flex items-center gap-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-48 h-48 bg-gradient-to-br from-primary/5 to-purple-500/5 rounded-full -translate-y-1/2 translate-x-1/3 blur-xl pointer-events-none"></div>
        <div class="relative w-16 h-16 bg-gradient-to-br from-primary to-purple-600 rounded-2xl flex items-center justify-center text-white font-extrabold text-xl shrink-0 shadow-lg shadow-primary/20">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="relative">
            <h3 class="text-base font-extrabold text-slate-800">{{ auth()->user()->name }}</h3>
            <p class="text-sm text-slate-400 font-medium">{{ auth()->user()->email }}</p>
            <div class="flex items-center gap-3 mt-2">
                <span class="text-[11px] text-slate-400 font-medium bg-slate-50/80 px-2 py-0.5 rounded-md"><i class="far fa-calendar text-[9px] mr-1"></i>Bergabung {{ auth()->user()->created_at->format('d M Y') }}</span>
                <span class="text-[11px] text-slate-400 font-medium bg-slate-50/80 px-2 py-0.5 rounded-md"><i class="fas fa-box text-[9px] mr-1"></i>{{ auth()->user()->orders()->count() }} pesanan</span>
            </div>
        </div>
    </div>

    <!-- Profile Form -->
    <div class="glass-card rounded-3xl overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-white/40">
            <h3 class="text-sm font-bold text-slate-800">Informasi Profil</h3>
            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">Perbarui nama dan alamat email</p>
        </div>
        <form action="{{ route('user.profile.update') }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block text-xs font-bold text-slate-500 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}"
                       class="w-full border border-slate-200/60 rounded-xl px-4 py-3 text-sm focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition bg-white/60 backdrop-blur-sm font-medium">
                @error('name')
                    <p class="text-xs text-red-500 mt-1 font-medium"><i class="fas fa-exclamation-circle text-[9px]"></i> {{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="email" class="block text-xs font-bold text-slate-500 mb-1.5">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}"
                       class="w-full border border-slate-200/60 rounded-xl px-4 py-3 text-sm focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition bg-white/60 backdrop-blur-sm font-medium">
                @error('email')
                    <p class="text-xs text-red-500 mt-1 font-medium"><i class="fas fa-exclamation-circle text-[9px]"></i> {{ $message }}</p>
                @enderror
            </div>
            <div class="flex justify-end pt-1">
                <button type="submit" class="text-white px-5 py-2.5 rounded-xl text-sm font-bold bg-gradient-to-r from-primary to-purple-600 hover:shadow-lg hover:shadow-primary/25 transition-all hover:-translate-y-0.5">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Change Password -->
    <div class="glass-card rounded-3xl overflow-hidden">
        <div class="px-6 py-4 border-b border-white/40">
            <h3 class="text-sm font-bold text-slate-800">Ubah Password</h3>
            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">Pastikan menggunakan password yang kuat</p>
        </div>
        <form action="{{ route('user.password.update') }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="current_password" class="block text-xs font-bold text-slate-500 mb-1.5">Password Saat Ini</label>
                <input type="password" name="current_password" id="current_password" placeholder="Masukkan password saat ini"
                       class="w-full border border-slate-200/60 rounded-xl px-4 py-3 text-sm focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition bg-white/60 backdrop-blur-sm font-medium placeholder:text-slate-400">
                @error('current_password')
                    <p class="text-xs text-red-500 mt-1 font-medium"><i class="fas fa-exclamation-circle text-[9px]"></i> {{ $message }}</p>
                @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-500 mb-1.5">Password Baru</label>
                    <input type="password" name="password" id="password" placeholder="Password baru"
                           class="w-full border border-slate-200/60 rounded-xl px-4 py-3 text-sm focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition bg-white/60 backdrop-blur-sm font-medium placeholder:text-slate-400">
                    @error('password')
                        <p class="text-xs text-red-500 mt-1 font-medium"><i class="fas fa-exclamation-circle text-[9px]"></i> {{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-500 mb-1.5">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Konfirmasi password"
                           class="w-full border border-slate-200/60 rounded-xl px-4 py-3 text-sm focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition bg-white/60 backdrop-blur-sm font-medium placeholder:text-slate-400">
                </div>
            </div>
            <div class="flex justify-end pt-1">
                <button type="submit" class="bg-gradient-to-r from-slate-800 to-slate-900 hover:shadow-xl hover:shadow-slate-900/20 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all hover:-translate-y-0.5">
                    Ubah Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
