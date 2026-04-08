@extends('layouts.admin')
@section('title', 'Data Buku')
@section('subtitle', 'Kelola semua koleksi buku di toko')

@section('content')
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
    <div class="flex items-center gap-3">
        <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-3 py-1 rounded-lg">{{ $books->total() }} buku</span>
    </div>
    <a href="{{ route('admin.books.create') }}"
       class="bg-gradient-to-r from-primary to-primary-dark hover:shadow-lg hover:shadow-primary/20 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all flex items-center gap-2">
        <i class="fas fa-plus text-xs"></i> Tambah Buku
    </a>
</div>

<!-- Filters -->
<div class="bg-white rounded-2xl border border-slate-100 p-4 mb-5">
    <form action="{{ route('admin.books.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau penulis..."
                   class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition">
        </div>
        <select name="category" class="px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition bg-white">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-slate-900 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-800 transition flex items-center gap-2">
            <i class="fas fa-search text-[10px]"></i> Filter
        </button>
        @if(request()->hasAny(['search', 'category']))
            <a href="{{ route('admin.books.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium text-slate-500 hover:bg-slate-50 transition text-center border border-slate-200">Reset</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider w-12">#</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Buku</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-3.5 text-right text-[10px] font-bold text-slate-400 uppercase tracking-wider">Harga</th>
                    <th class="px-6 py-3.5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Stok</th>
                    <th class="px-6 py-3.5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3.5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($books as $index => $book)
                <tr class="hover:bg-slate-50/50 transition group">
                    <td class="px-6 py-4 text-xs text-slate-400">{{ $books->firstItem() + $index }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-10 h-14 object-cover rounded-lg shadow-sm">
                            @else
                                <div class="w-10 h-14 bg-gradient-to-br from-slate-100 to-slate-50 rounded-lg flex items-center justify-center border border-slate-100">
                                    <i class="fas fa-book text-slate-300 text-xs"></i>
                                </div>
                            @endif
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-900 text-[13px] truncate max-w-[200px]">{{ $book->title }}</p>
                                <p class="text-[11px] text-slate-400">{{ $book->author }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center bg-blue-50 text-blue-600 px-2.5 py-1 rounded-lg text-[11px] font-semibold border border-blue-100">{{ $book->category->name }}</span>
                    </td>
                    <td class="px-6 py-4 text-right font-semibold text-slate-900 text-[13px]">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        @if($book->stock > 10)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100">{{ $book->stock }}</span>
                        @elseif($book->stock > 0)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-amber-50 text-amber-600 border border-amber-100">{{ $book->stock }}</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-red-50 text-red-600 border border-red-100">Habis</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($book->is_active)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-50 text-slate-400 border border-slate-100">
                                <span class="w-1.5 h-1.5 bg-slate-300 rounded-full"></span> Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('admin.books.edit', $book) }}"
                               class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition" title="Edit">
                                <i class="fas fa-pen text-xs"></i>
                            </a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 transition" title="Hapus">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-14 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center mb-3">
                                <i class="fas fa-book-open text-slate-300 text-xl"></i>
                            </div>
                            <p class="text-sm font-medium text-slate-400">Belum ada buku</p>
                            <p class="text-[11px] text-slate-300 mt-0.5">Tambahkan buku pertama Anda</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($books->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $books->links() }}
    </div>
    @endif
</div>
@endsection
