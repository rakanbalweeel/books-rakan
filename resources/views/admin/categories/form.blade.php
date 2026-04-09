@extends('layouts.admin')
@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('subtitle', $category->exists ? $category->name : 'Buat kategori buku baru')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-primary transition font-semibold bg-white/50 hover:bg-white px-4 py-2 rounded-xl border border-slate-200/50">
            <i class="fas fa-arrow-left text-xs"></i> Kembali
        </a>
    </div>

    <div class="glass-card rounded-3xl p-8">
        <div class="flex items-center gap-3 mb-7">
            <div class="w-12 h-12 bg-gradient-to-br from-primary to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-primary/20">
                <i class="fas fa-{{ $category->exists ? 'pen' : 'plus' }} text-white text-sm"></i>
            </div>
            <div>
                <h3 class="font-extrabold text-slate-800 text-base">{{ $category->exists ? 'Edit Kategori' : 'Kategori Baru' }}</h3>
                <p class="text-xs text-slate-400 font-medium">Isi form berikut dengan lengkap</p>
            </div>
        </div>

        <form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
              method="POST">
            @csrf
            @if($category->exists)
                @method('PUT')
            @endif

            <div class="mb-6">
                <label for="name" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Kategori <span class="text-red-400">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required
                       class="w-full px-5 py-3.5 border border-slate-200/60 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-white/50 @error('name') border-red-400 ring-2 ring-red-100 @enderror"
                       placeholder="Masukkan nama kategori...">
                @error('name')
                    <p class="text-red-500 text-[11px] mt-1.5 font-medium"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-8">
                <label for="description" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Deskripsi</label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-5 py-3.5 border border-slate-200/60 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-white/50 @error('description') border-red-400 ring-2 ring-red-100 @enderror"
                          placeholder="Deskripsi singkat kategori...">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-[11px] mt-1.5 font-medium"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-6 border-t border-slate-100/60">
                <button type="submit"
                        class="bg-gradient-to-r from-primary to-purple-600 hover:shadow-xl hover:shadow-primary/25 text-white px-7 py-3.5 rounded-2xl text-sm font-bold transition-all hover:-translate-y-0.5">
                    <i class="fas fa-save mr-2"></i> {{ $category->exists ? 'Perbarui' : 'Simpan' }}
                </button>
                <a href="{{ route('admin.categories.index') }}" class="px-7 py-3.5 rounded-2xl text-sm font-bold text-slate-500 hover:bg-slate-50 transition border border-slate-200/50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
