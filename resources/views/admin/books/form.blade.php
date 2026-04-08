@extends('layouts.admin')
@section('title', $book->exists ? 'Edit Buku' : 'Tambah Buku')
@section('subtitle', $book->exists ? $book->title : 'Tambah buku baru ke koleksi')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('admin.books.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-slate-600 transition">
            <i class="fas fa-arrow-left text-xs"></i> Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 p-6">
        <form action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if($book->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Title -->
                <div class="md:col-span-2">
                    <label for="title" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Judul Buku <span class="text-red-400">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" required
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-slate-50/50 @error('title') border-red-400 @enderror">
                    @error('title')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Author -->
                <div>
                    <label for="author" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Penulis <span class="text-red-400">*</span></label>
                    <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}" required
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-slate-50/50 @error('author') border-red-400 @enderror">
                    @error('author')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Kategori <span class="text-red-400">*</span></label>
                    <select name="category_id" id="category_id" required
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-slate-50/50 @error('category_id') border-red-400 @enderror">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Harga (Rp) <span class="text-red-400">*</span></label>
                    <input type="number" name="price" id="price" value="{{ old('price', $book->price) }}" required min="0" step="0.01"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-slate-50/50 @error('price') border-red-400 @enderror">
                    @error('price')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Old Price -->
                <div>
                    <label for="old_price" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Harga Lama (Rp)</label>
                    <input type="number" name="old_price" id="old_price" value="{{ old('old_price', $book->old_price) }}" min="0" step="0.01"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-slate-50/50">
                </div>

                <!-- Stock -->
                <div>
                    <label for="stock" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Stok <span class="text-red-400">*</span></label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $book->stock ?? 0) }}" required min="0"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-slate-50/50 @error('stock') border-red-400 @enderror">
                    @error('stock')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Active -->
                <div class="flex items-end pb-1">
                    <label class="flex items-center gap-3 cursor-pointer bg-slate-50/50 px-4 py-3 rounded-xl border border-slate-200 w-full">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $book->is_active ?? true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-slate-300 text-primary focus:ring-primary">
                        <span class="text-sm text-slate-700">Aktif (ditampilkan di website)</span>
                    </label>
                </div>

                <!-- Cover Image -->
                <div class="md:col-span-2">
                    <label for="cover_image" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Cover Buku</label>
                    @if($book->cover_image)
                        <div class="mb-3 flex items-center gap-3">
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-16 h-24 object-cover rounded-xl shadow-sm border border-slate-100">
                            <p class="text-[11px] text-slate-400">Cover saat ini</p>
                        </div>
                    @endif
                    <input type="file" name="cover_image" id="cover_image" accept="image/jpeg,image/png,image/jpg,image/webp"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-dark @error('cover_image') border-red-400 @enderror">
                    <p class="text-[11px] text-slate-400 mt-1.5">Format: JPEG, PNG, JPG, WEBP. Maks: 2MB</p>
                    @error('cover_image')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="description" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Deskripsi</label>
                    <textarea name="description" id="description" rows="4"
                              class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-slate-50/50 @error('description') border-red-400 @enderror">{{ old('description', $book->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6 pt-5 border-t border-slate-100">
                <button type="submit"
                        class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-xl text-sm font-semibold transition shadow-sm shadow-primary/20">
                    <i class="fas fa-save mr-1.5"></i> {{ $book->exists ? 'Perbarui' : 'Simpan' }}
                </button>
                <a href="{{ route('admin.books.index') }}" class="px-6 py-3 rounded-xl text-sm font-medium text-slate-500 hover:bg-slate-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
