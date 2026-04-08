@extends('layouts.admin')
@section('title', 'Kategori Buku')
@section('subtitle', 'Kelola semua kategori koleksi buku')

@section('content')
<div class="flex items-center justify-between mb-6">
    <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-3 py-1 rounded-lg">{{ $categories->total() }} kategori</span>
    <a href="{{ route('admin.categories.create') }}"
       class="bg-gradient-to-r from-primary to-primary-dark hover:shadow-lg hover:shadow-primary/20 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all flex items-center gap-2">
        <i class="fas fa-plus text-xs"></i> Tambah Kategori
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider w-12">#</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Kategori</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Slug</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Deskripsi</th>
                    <th class="px-6 py-3.5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jumlah Buku</th>
                    <th class="px-6 py-3.5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($categories as $index => $category)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-6 py-4 text-xs text-slate-400">{{ $categories->firstItem() + $index }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl flex items-center justify-center border border-blue-100">
                                <i class="fas fa-layer-group text-blue-400 text-xs"></i>
                            </div>
                            <span class="font-semibold text-slate-900 text-[13px]">{{ $category->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <code class="bg-slate-50 text-slate-500 px-2.5 py-1 rounded-lg text-[11px] font-mono border border-slate-100">{{ $category->slug }}</code>
                    </td>
                    <td class="px-6 py-4 text-[13px] text-slate-400 max-w-xs truncate">{{ $category->description ?? '-' }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center bg-blue-50 text-blue-600 px-2.5 py-1 rounded-lg text-[11px] font-semibold border border-blue-100">{{ $category->books_count }} buku</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                               class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition" title="Edit">
                                <i class="fas fa-pen text-xs"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                    <td colspan="6" class="px-6 py-14 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center mb-3">
                                <i class="fas fa-folder-open text-slate-300 text-xl"></i>
                            </div>
                            <p class="text-sm font-medium text-slate-400">Belum ada kategori</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $categories->links() }}
    </div>
    @endif
</div>
@endsection
