@extends(auth()->check() ? 'layouts.user' : 'layouts.app')

@section('title', 'Toko')

@push('styles')
<style>
    .book-card-shop { transition: all 0.4s ease; }
    .book-card-shop:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
    .filter-card { transition: all 0.3s ease; }
    .category-link { transition: all 0.2s ease; padding: 6px 10px; border-radius: 8px; }
    .category-link:hover { background: rgba(226,62,50,0.05); }
    .category-link.active { background: rgba(226,62,50,0.08); }
</style>
@endpush

@section('content')
<section class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-10 gap-4">
            <div>
                <div class="inline-flex items-center gap-2 bg-primary/5 text-primary px-3 py-1 rounded-full text-xs font-semibold mb-3">
                    <i class="fas fa-store"></i> Koleksi Buku
                </div>
                <h1 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900">Toko Buku</h1>
                <p class="text-gray-500 text-sm mt-1">Temukan buku favoritmu dari berbagai genre dan penulis</p>
            </div>
            <div class="flex items-center gap-2 text-sm text-gray-400">
                <i class="fas fa-book-open"></i>
                <span>{{ $books->total() }} buku ditemukan</span>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <aside class="lg:w-72 shrink-0">
                <!-- Search -->
                <form action="{{ route('shop.index') }}" method="GET" class="mb-6">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku atau penulis..."
                               class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 text-sm bg-white shadow-sm transition">
                        <i class="fas fa-search absolute left-4 top-3.5 text-gray-400 text-sm"></i>
                    </div>
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                </form>

                <!-- Categories -->
                <div class="filter-card bg-white border border-gray-100 rounded-2xl p-5 mb-5 shadow-sm">
                    <h3 class="font-semibold text-gray-900 text-sm mb-4 flex items-center gap-2">
                        <div class="w-6 h-6 bg-primary/10 rounded-lg flex items-center justify-center">
                            <i class="fas fa-layer-group text-primary text-[10px]"></i>
                        </div>
                        Kategori
                    </h3>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('shop.index', array_merge(request()->except('category', 'page'))) }}"
                               class="category-link text-sm {{ !request('category') ? 'active text-primary font-semibold' : 'text-gray-600 hover:text-primary' }} flex justify-between items-center">
                                <span>Semua Kategori</span>
                                <span class="text-[11px] bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">{{ $books->total() }}</span>
                            </a>
                        </li>
                        @foreach($categories as $category)
                        <li>
                            <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $category->id])) }}"
                               class="category-link text-sm {{ request('category') == $category->id ? 'active text-primary font-semibold' : 'text-gray-600 hover:text-primary' }} flex justify-between items-center">
                                <span>{{ $category->name }}</span>
                                <span class="text-[11px] bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">{{ $category->books_count }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Sort -->
                <div class="filter-card bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
                    <h3 class="font-semibold text-gray-900 text-sm mb-4 flex items-center gap-2">
                        <div class="w-6 h-6 bg-amber-50 rounded-lg flex items-center justify-center">
                            <i class="fas fa-sort text-amber-500 text-[10px]"></i>
                        </div>
                        Urutkan
                    </h3>
                    <ul class="space-y-1">
                        @php
                            $sorts = ['' => 'Terbaru', 'price_low' => 'Harga Terendah', 'price_high' => 'Harga Tertinggi', 'newest' => 'Paling Baru'];
                        @endphp
                        @foreach($sorts as $key => $label)
                        <li>
                            <a href="{{ route('shop.index', array_merge(request()->except('page', 'sort'), $key ? ['sort' => $key] : [])) }}"
                               class="category-link text-sm {{ request('sort', '') == $key ? 'active text-primary font-semibold' : 'text-gray-600 hover:text-primary' }} block">
                                {{ $label }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </aside>

            <!-- Book Grid -->
            <div class="flex-1">
                @if(request('search'))
                    <div class="mb-6 flex items-center gap-3 bg-blue-50/50 border border-blue-100 rounded-xl px-4 py-3">
                        <i class="fas fa-search text-blue-400 text-sm"></i>
                        <p class="text-sm text-gray-600">Hasil pencarian untuk: <strong class="text-gray-900">"{{ request('search') }}"</strong></p>
                        <a href="{{ route('shop.index') }}" class="ml-auto text-xs text-primary hover:underline font-medium"><i class="fas fa-times mr-1"></i>Hapus</a>
                    </div>
                @endif

                @if($books->isEmpty())
                    <div class="text-center py-20 bg-white rounded-2xl border border-gray-100 shadow-sm">
                        <div class="w-20 h-20 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-5">
                            <i class="fas fa-search text-4xl text-gray-300"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-700">Buku tidak ditemukan</h3>
                        <p class="text-sm text-gray-400 mt-1 mb-6">Coba kata kunci lain atau lihat semua buku</p>
                        <a href="{{ route('shop.index') }}" class="btn-primary inline-block text-white px-6 py-2.5 rounded-xl text-sm font-semibold">Lihat Semua Buku</a>
                    </div>
                @else
                    @php
                        $gradients = ['from-green-50 to-emerald-100','from-orange-50 to-red-50','from-amber-50 to-yellow-50','from-violet-50 to-purple-50','from-pink-50 to-rose-50','from-teal-50 to-cyan-50','from-blue-50 to-blue-100','from-sky-50 to-sky-100'];
                        $icons = ['fa-book','fa-book-open','fa-feather-pointed','fa-wand-magic-sparkles','fa-tree','fa-heart','fa-star','fa-gem'];
                    @endphp
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-5">
                        @foreach($books as $book)
                        @php
                            $gradient = $gradients[$book->id % count($gradients)];
                            $icon = $icons[$book->id % count($icons)];
                        @endphp
                        <a href="{{ route('shop.show', $book) }}" class="book-card-shop group cursor-pointer block bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm">
                            <div class="relative bg-gradient-to-br {{ $gradient }} p-6 aspect-[3/4] flex items-center justify-center overflow-hidden">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="absolute inset-0 w-full h-full object-cover">
                                @else
                                    <i class="fas {{ $icon }} text-5xl text-gray-600 opacity-30 group-hover:scale-110 group-hover:opacity-50 transition-all duration-500"></i>
                                @endif
                                @if($book->old_price)
                                    <span class="absolute top-3 right-3 bg-primary text-white text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-sm">DISKON</span>
                                @endif
                                @if($book->stock <= 0)
                                    <span class="absolute top-3 left-3 bg-gray-800 text-white text-[10px] font-bold px-2.5 py-1 rounded-lg">Habis</span>
                                @endif
                            </div>
                            <div class="p-4">
                                <p class="text-[11px] text-gray-400 mb-1 font-medium">{{ $book->author }}</p>
                                <h3 class="text-sm font-semibold text-gray-900 mb-2 leading-tight line-clamp-2 group-hover:text-primary transition">{{ $book->title }}</h3>
                                <div class="flex items-center gap-2 mb-2">
                                    @if($book->old_price)
                                        <span class="text-[11px] text-gray-400 line-through">Rp {{ number_format($book->old_price, 0, ',', '.') }}</span>
                                    @endif
                                    <span class="text-sm font-bold text-primary">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[11px] text-gray-400 bg-gray-50 px-2 py-0.5 rounded-full">{{ $book->category->name ?? '-' }}</span>
                                    <div class="flex gap-0.5">
                                        @for($i = 0; $i < 5; $i++)
                                        <i class="fas fa-star text-[8px] text-amber-400"></i>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-10">
                        {{ $books->links('pagination::tailwind') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
