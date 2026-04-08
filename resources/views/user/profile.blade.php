@extends('layouts.user')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-2xl">
    <!-- Account Info -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6 flex items-center gap-5">
        <div class="w-14 h-14 bg-primary rounded-full flex items-center justify-center text-white font-bold text-xl shrink-0">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <h3 class="text-base font-bold text-gray-900">{{ auth()->user()->name }}</h3>
            <p class="text-sm text-gray-400">{{ auth()->user()->email }}</p>
            <div class="flex items-center gap-3 mt-1.5">
                <span class="text-[11px] text-gray-400"><i class="far fa-calendar text-[9px] mr-1"></i>Bergabung {{ auth()->user()->created_at->format('d M Y') }}</span>
                <span class="text-[11px] text-gray-400"><i class="fas fa-box text-[9px] mr-1"></i>{{ auth()->user()->orders()->count() }} pesanan</span>
            </div>
        </div>
    </div>

    <!-- Profile Form -->
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-50">
            <h3 class="text-sm font-semibold text-gray-900">Informasi Profil</h3>
            <p class="text-[11px] text-gray-400 mt-0.5">Perbarui nama dan alamat email</p>
        </div>
        <form action="{{ route('user.profile.update') }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block text-xs font-medium text-gray-500 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition bg-[#f9f9fb]">
                @error('name')
                    <p class="text-xs text-red-500 mt-1"><i class="fas fa-exclamation-circle text-[9px]"></i> {{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="email" class="block text-xs font-medium text-gray-500 mb-1.5">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition bg-[#f9f9fb]">
                @error('email')
                    <p class="text-xs text-red-500 mt-1"><i class="fas fa-exclamation-circle text-[9px]"></i> {{ $message }}</p>
                @enderror
            </div>
            <div class="flex justify-end pt-1">
                <button type="submit" class="btn-primary text-white px-5 py-2.5 rounded-xl text-sm font-medium">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Change Password -->
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-50">
            <h3 class="text-sm font-semibold text-gray-900">Ubah Password</h3>
            <p class="text-[11px] text-gray-400 mt-0.5">Pastikan menggunakan password yang kuat</p>
        </div>
        <form action="{{ route('user.password.update') }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="current_password" class="block text-xs font-medium text-gray-500 mb-1.5">Password Saat Ini</label>
                <input type="password" name="current_password" id="current_password" placeholder="Masukkan password saat ini"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition bg-[#f9f9fb]">
                @error('current_password')
                    <p class="text-xs text-red-500 mt-1"><i class="fas fa-exclamation-circle text-[9px]"></i> {{ $message }}</p>
                @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-medium text-gray-500 mb-1.5">Password Baru</label>
                    <input type="password" name="password" id="password" placeholder="Password baru"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition bg-[#f9f9fb]">
                    @error('password')
                        <p class="text-xs text-red-500 mt-1"><i class="fas fa-exclamation-circle text-[9px]"></i> {{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-medium text-gray-500 mb-1.5">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Konfirmasi password"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition bg-[#f9f9fb]">
                </div>
            </div>
            <div class="flex justify-end pt-1">
                <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition">
                    Ubah Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
