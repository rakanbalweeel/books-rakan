@extends('layouts.admin')
@section('title', 'Data Buku')

@section('content')
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
    <p class="text-sm text-gray-500">Kelola semua data buku</p>
    <a href="{{ route('admin.books.create') }}"
       class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Tambah Buku
    </a>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5">
    <form action="{{ route('admin.books.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau penulis..."
               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-transparent outline-none">
        <select name="category" class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-transparent outline-none">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-gray-800 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-gray-900 transition">
            <i class="fas fa-search mr-1"></i> Filter
        </button>
        @if(request()->hasAny(['search', 'category']))
            <a href="{{ route('admin.books.index') }}" class="px-5 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition text-center">Reset</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase w-12">#</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Cover</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Judul</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Penulis</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Harga</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Stok</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($books as $index => $book)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-gray-500">{{ $books->firstItem() + $index }}</td>
                    <td class="px-5 py-3">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-10 h-14 object-cover rounded shadow-sm">
                        @else
                            <div class="w-10 h-14 bg-gray-100 rounded flex items-center justify-center">
                                <i class="fas fa-book text-gray-400"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-5 py-3 font-medium text-gray-900 max-w-[200px] truncate">{{ $book->title }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $book->author }}</td>
                    <td class="px-5 py-3">
                        <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded-full text-xs font-medium">{{ $book->category->name }}</span>
                    </td>
                    <td class="px-5 py-3 text-right text-gray-900 font-medium">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                    <td class="px-5 py-3 text-center">
                        <span class="{{ $book->stock > 0 ? 'text-green-600' : 'text-red-500' }} font-medium">{{ $book->stock }}</span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        @if($book->is_active)
                            <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-medium">Aktif</span>
                        @else
                            <span class="bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full text-xs font-medium">Non-Aktif</span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.books.edit', $book) }}"
                               class="text-blue-500 hover:text-blue-700 p-1.5 rounded hover:bg-blue-50 transition" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 p-1.5 rounded hover:bg-red-50 transition" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-5 py-8 text-center text-gray-400">
                        <i class="fas fa-book-open text-3xl mb-2"></i>
                        <p>Belum ada buku.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($books->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $books->links() }}
    </div>
    @endif
</div>
@endsection
