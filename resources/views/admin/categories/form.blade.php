@extends('layouts.admin')
@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('subtitle', $category->exists ? $category->name : 'Buat kategori buku baru')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-slate-600 transition">
            <i class="fas fa-arrow-left text-xs"></i> Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 p-6">
        <form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
              method="POST">
            @csrf
            @if($category->exists)
                @method('PUT')
            @endif

            <div class="mb-5">
                <label for="name" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Nama Kategori <span class="text-red-400">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-slate-50/50 @error('name') border-red-400 @enderror">
                @error('name')
                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="description" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Deskripsi</label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-slate-50/50 @error('description') border-red-400 @enderror">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-5 border-t border-slate-100">
                <button type="submit"
                        class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-xl text-sm font-semibold transition shadow-sm shadow-primary/20">
                    <i class="fas fa-save mr-1.5"></i> {{ $category->exists ? 'Perbarui' : 'Simpan' }}
                </button>
                <a href="{{ route('admin.categories.index') }}" class="px-6 py-3 rounded-xl text-sm font-medium text-slate-500 hover:bg-slate-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
