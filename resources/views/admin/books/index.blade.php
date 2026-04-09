@extends('layouts.admin')
@section('title', 'Data Buku')
@section('subtitle', 'Kelola semua koleksi buku di toko')

@section('content')
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/20">
            <i class="fas fa-book text-white text-sm"></i>
        </div>
        <div>
            <span class="text-xs font-bold text-slate-500">Total</span>
            <p class="text-lg font-extrabold text-slate-800">{{ $books->total() }} Buku</p>
        </div>
    </div>
    <a href="{{ route('admin.books.create') }}"
       class="bg-gradient-to-r from-primary to-purple-600 hover:shadow-xl hover:shadow-primary/25 text-white px-6 py-3 rounded-2xl text-sm font-bold transition-all flex items-center gap-2.5 hover:-translate-y-0.5">
        <i class="fas fa-plus text-xs"></i> Tambah Buku
    </a>
</div>

<!-- Filters -->
<div class="glass-card rounded-2xl p-5 mb-6">
    <form action="{{ route('admin.books.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau penulis..."
                   class="w-full pl-11 pr-4 py-3 border border-slate-200/60 rounded-xl text-sm focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition bg-white/50">
        </div>
        <select name="category" class="px-4 py-3 border border-slate-200/60 rounded-xl text-sm focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition bg-white/50">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-slate-800 text-white px-6 py-3 rounded-xl text-sm font-bold hover:bg-slate-700 transition flex items-center gap-2">
            <i class="fas fa-search text-[10px]"></i> Filter
        </button>
        @if(request()->hasAny(['search', 'category']))
            <a href="{{ route('admin.books.index') }}" class="px-5 py-3 rounded-xl text-sm font-bold text-slate-500 hover:bg-white transition text-center border border-slate-200/60">Reset</a>
        @endif
    </form>
</div>

<div class="glass-card rounded-3xl overflow-hidden hover-lift">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gradient-to-r from-slate-50/80 to-indigo-50/30">
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider w-12">#</th>
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Buku</th>
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kategori</th>
                    <th class="px-7 py-4 text-right text-[10px] font-bold text-slate-400 uppercase tracking-wider">Harga</th>
                    <th class="px-7 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Stok</th>
                    <th class="px-7 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</th>
                    <th class="px-7 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100/50">
                @forelse($books as $index => $book)
                <tr class="hover:bg-primary/[0.02] transition-colors group">
                    <td class="px-7 py-4 text-xs text-slate-400 font-bold">{{ $books->firstItem() + $index }}</td>
                    <td class="px-7 py-4">
                        <div class="flex items-center gap-3.5">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-11 h-[60px] object-cover rounded-xl shadow-md group-hover:shadow-lg transition ring-2 ring-white">
                            @else
                                <div class="w-11 h-[60px] bg-gradient-to-br from-slate-100 to-indigo-50 rounded-xl flex items-center justify-center border border-slate-200/50 shadow-sm">
                                    <i class="fas fa-book text-slate-300 text-xs"></i>
                                </div>
                            @endif
                            <div class="min-w-0">
                                <p class="font-bold text-slate-800 text-[13px] truncate max-w-[200px]">{{ $book->title }}</p>
                                <p class="text-[11px] text-slate-400 font-medium mt-0.5">{{ $book->author }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-7 py-4">
                        <span class="inline-flex items-center bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-600 px-3 py-1.5 rounded-full text-[11px] font-bold border border-blue-200/50">{{ $book->category->name }}</span>
                    </td>
                    <td class="px-7 py-4 text-right font-bold text-slate-800 text-[13px]">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                    <td class="px-7 py-4 text-center">
                        @if($book->stock > 10)
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200/50">{{ $book->stock }}</span>
                        @elseif($book->stock > 0)
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-600 border border-amber-200/50">{{ $book->stock }}</span>
                        @else
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-bold bg-red-50 text-red-600 border border-red-200/50">Habis</span>
                        @endif
                    </td>
                    <td class="px-7 py-4 text-center">
                        @if($book->is_active)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200/50">
                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold bg-slate-50 text-slate-400 border border-slate-200/50">
                                <span class="w-1.5 h-1.5 bg-slate-300 rounded-full"></span> Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="px-7 py-4">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('admin.books.edit', $book) }}"
                               class="w-9 h-9 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all hover:shadow-sm" title="Edit">
                                <i class="fas fa-pen text-xs"></i>
                            </a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-9 h-9 rounded-xl flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all hover:shadow-sm" title="Hapus">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-7 py-20 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-slate-100 to-indigo-50 rounded-3xl flex items-center justify-center mb-4 shadow-inner">
                                <i class="fas fa-book-open text-slate-300 text-2xl"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-400">Belum ada buku</p>
                            <p class="text-xs text-slate-300 mt-1">Tambahkan buku pertama Anda</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($books->hasPages())
    <div class="px-7 py-5 border-t border-slate-100/60">
        {{ $books->links() }}
    </div>
    @endif
</div>
@endsection
