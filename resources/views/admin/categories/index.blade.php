@extends('layouts.admin')
@section('title', 'Kategori Buku')
@section('subtitle', 'Kelola semua kategori koleksi buku')

@section('content')
<div class="flex items-center justify-between mb-7">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/20">
            <i class="fas fa-layer-group text-white text-sm"></i>
        </div>
        <div>
            <span class="text-xs font-bold text-slate-500">Total</span>
            <p class="text-lg font-extrabold text-slate-800">{{ $categories->total() }} Kategori</p>
        </div>
    </div>
    <a href="{{ route('admin.categories.create') }}"
       class="bg-gradient-to-r from-primary to-purple-600 hover:shadow-xl hover:shadow-primary/25 text-white px-6 py-3 rounded-2xl text-sm font-bold transition-all flex items-center gap-2.5 hover:-translate-y-0.5">
        <i class="fas fa-plus text-xs"></i> Tambah Kategori
    </a>
</div>

<div class="glass-card rounded-3xl overflow-hidden hover-lift">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gradient-to-r from-slate-50/80 to-indigo-50/30">
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider w-12">#</th>
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Kategori</th>
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Slug</th>
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Deskripsi</th>
                    <th class="px-7 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jumlah Buku</th>
                    <th class="px-7 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100/50">
                @forelse($categories as $index => $category)
                <tr class="hover:bg-primary/[0.02] transition-colors group">
                    <td class="px-7 py-4 text-xs text-slate-400 font-bold">{{ $categories->firstItem() + $index }}</td>
                    <td class="px-7 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-100 to-indigo-50 rounded-2xl flex items-center justify-center border border-blue-200/50 shadow-sm group-hover:shadow-md group-hover:shadow-blue-100 transition">
                                <i class="fas fa-layer-group text-blue-500 text-xs"></i>
                            </div>
                            <span class="font-bold text-slate-800 text-[13px]">{{ $category->name }}</span>
                        </div>
                    </td>
                    <td class="px-7 py-4">
                        <code class="bg-gradient-to-r from-slate-50 to-indigo-50/50 text-slate-500 px-3 py-1.5 rounded-xl text-[11px] font-mono border border-slate-200/60">{{ $category->slug }}</code>
                    </td>
                    <td class="px-7 py-4 text-[13px] text-slate-400 max-w-xs truncate">{{ $category->description ?? '-' }}</td>
                    <td class="px-7 py-4 text-center">
                        <span class="inline-flex items-center bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-600 px-3 py-1.5 rounded-full text-[11px] font-bold border border-blue-200/50 shadow-sm">
                            <i class="fas fa-book text-[8px] mr-1.5"></i>{{ $category->books_count }} buku
                        </span>
                    </td>
                    <td class="px-7 py-4">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                               class="w-9 h-9 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all hover:shadow-sm" title="Edit">
                                <i class="fas fa-pen text-xs"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                    <td colspan="6" class="px-7 py-20 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-slate-100 to-indigo-50 rounded-3xl flex items-center justify-center mb-4 shadow-inner">
                                <i class="fas fa-folder-open text-slate-300 text-2xl"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-400">Belum ada kategori</p>
                            <p class="text-xs text-slate-300 mt-1">Mulai dengan menambahkan kategori pertama</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())
    <div class="px-7 py-5 border-t border-slate-100/60">
        {{ $categories->links() }}
    </div>
    @endif
</div>
@endsection
