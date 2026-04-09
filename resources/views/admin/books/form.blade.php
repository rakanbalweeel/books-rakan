@extends('layouts.admin')
@section('title', $book->exists ? 'Edit Buku' : 'Tambah Buku')
@section('subtitle', $book->exists ? $book->title : 'Tambah buku baru ke koleksi')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('admin.books.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-primary transition font-semibold bg-white/50 hover:bg-white px-4 py-2 rounded-xl border border-slate-200/50">
            <i class="fas fa-arrow-left text-xs"></i> Kembali
        </a>
    </div>

    <div class="glass-card rounded-3xl p-8">
        <div class="flex items-center gap-3 mb-7">
            <div class="w-12 h-12 bg-gradient-to-br from-primary to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-primary/20">
                <i class="fas fa-{{ $book->exists ? 'pen' : 'plus' }} text-white text-sm"></i>
            </div>
            <div>
                <h3 class="font-extrabold text-slate-800 text-base">{{ $book->exists ? 'Edit Buku' : 'Buku Baru' }}</h3>
                <p class="text-xs text-slate-400 font-medium">Isi form berikut dengan lengkap</p>
            </div>
        </div>

        <form action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if($book->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Title -->
                <div class="md:col-span-2">
                    <label for="title" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Judul Buku <span class="text-red-400">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" required
                           class="w-full px-5 py-3.5 border border-slate-200/60 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-white/50 @error('title') border-red-400 ring-2 ring-red-100 @enderror"
                           placeholder="Masukkan judul buku...">
                    @error('title')
                        <p class="text-red-500 text-[11px] mt-1.5 font-medium"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Author -->
                <div>
                    <label for="author" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Penulis <span class="text-red-400">*</span></label>
                    <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}" required
                           class="w-full px-5 py-3.5 border border-slate-200/60 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-white/50 @error('author') border-red-400 ring-2 ring-red-100 @enderror"
                           placeholder="Nama penulis...">
                    @error('author')
                        <p class="text-red-500 text-[11px] mt-1.5 font-medium"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Kategori <span class="text-red-400">*</span></label>
                    <select name="category_id" id="category_id" required
                            class="w-full px-5 py-3.5 border border-slate-200/60 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-white/50 @error('category_id') border-red-400 ring-2 ring-red-100 @enderror">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-500 text-[11px] mt-1.5 font-medium"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Harga (Rp) <span class="text-red-400">*</span></label>
                    <input type="number" name="price" id="price" value="{{ old('price', $book->price) }}" required min="0" step="0.01"
                           class="w-full px-5 py-3.5 border border-slate-200/60 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-white/50 @error('price') border-red-400 ring-2 ring-red-100 @enderror"
                           placeholder="0">
                    @error('price')
                        <p class="text-red-500 text-[11px] mt-1.5 font-medium"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Old Price -->
                <div>
                    <label for="old_price" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Harga Lama (Rp)</label>
                    <input type="number" name="old_price" id="old_price" value="{{ old('old_price', $book->old_price) }}" min="0" step="0.01"
                           class="w-full px-5 py-3.5 border border-slate-200/60 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-white/50"
                           placeholder="0">
                </div>

                <!-- Stock -->
                <div>
                    <label for="stock" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Stok <span class="text-red-400">*</span></label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $book->stock ?? 0) }}" required min="0"
                           class="w-full px-5 py-3.5 border border-slate-200/60 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-white/50 @error('stock') border-red-400 ring-2 ring-red-100 @enderror"
                           placeholder="0">
                    @error('stock')
                        <p class="text-red-500 text-[11px] mt-1.5 font-medium"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Active -->
                <div class="flex items-end pb-1">
                    <label class="flex items-center gap-3 cursor-pointer bg-white/50 px-5 py-3.5 rounded-2xl border border-slate-200/60 w-full hover:border-primary/30 transition">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $book->is_active ?? true) ? 'checked' : '' }}
                               class="w-5 h-5 rounded-lg border-slate-300 text-primary focus:ring-primary">
                        <span class="text-sm text-slate-700 font-medium">Aktif (ditampilkan di website)</span>
                    </label>
                </div>

                <!-- Cover Image -->
                <div class="md:col-span-2">
                    <label for="cover_image" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Cover Buku</label>
                    @if($book->cover_image)
                        <div class="mb-3 flex items-center gap-4">
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-16 h-24 object-cover rounded-2xl shadow-md ring-2 ring-white">
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Cover saat ini</p>
                                <p class="text-[11px] text-slate-400">Upload file baru untuk mengganti</p>
                            </div>
                        </div>
                    @endif
                    <input type="file" name="cover_image" id="cover_image" accept="image/jpeg,image/png,image/jpg,image/webp"
                           class="w-full px-5 py-3 border border-slate-200/60 rounded-2xl text-sm bg-white/50 file:mr-4 file:py-2 file:px-5 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-gradient-to-r file:from-primary file:to-purple-600 file:text-white hover:file:shadow-lg file:transition-all @error('cover_image') border-red-400 ring-2 ring-red-100 @enderror">
                    <p class="text-[11px] text-slate-400 mt-2 font-medium"><i class="fas fa-info-circle mr-1"></i>Format: JPEG, PNG, JPG, WEBP. Maks: 2MB</p>
                    @error('cover_image')
                        <p class="text-red-500 text-[11px] mt-1.5 font-medium"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="description" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Deskripsi</label>
                    <textarea name="description" id="description" rows="4"
                              class="w-full px-5 py-3.5 border border-slate-200/60 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-white/50 @error('description') border-red-400 ring-2 ring-red-100 @enderror"
                              placeholder="Deskripsi singkat tentang buku...">{{ old('description', $book->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-[11px] mt-1.5 font-medium"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 mt-8 pt-6 border-t border-slate-100/60">
                <button type="submit"
                        class="bg-gradient-to-r from-primary to-purple-600 hover:shadow-xl hover:shadow-primary/25 text-white px-7 py-3.5 rounded-2xl text-sm font-bold transition-all hover:-translate-y-0.5">
                    <i class="fas fa-save mr-2"></i> {{ $book->exists ? 'Perbarui' : 'Simpan' }}
                </button>
                <a href="{{ route('admin.books.index') }}" class="px-7 py-3.5 rounded-2xl text-sm font-bold text-slate-500 hover:bg-slate-50 transition border border-slate-200/50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
