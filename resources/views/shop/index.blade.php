@extends(auth()->check() ? 'layouts.user' : 'layouts.app')

@section('title', 'Toko')

@push('styles')
<style>
    .book-card { transition: all 0.25s ease; }
    .book-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,0.06); }
    .book-card .cover-overlay { opacity: 0; transition: all 0.3s ease; }
    .book-card:hover .cover-overlay { opacity: 1; }
</style>
@endpush

@section('content')
<section class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-7">
            <!-- Sidebar -->
            <aside class="lg:w-60 shrink-0">
                <!-- Search -->
                <form action="{{ route('shop.index') }}" method="GET" class="mb-5">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku..."
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 text-sm bg-white transition">
                        <i class="fas fa-search absolute left-3.5 top-3 text-gray-300 text-xs"></i>
                    </div>
                    @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                    @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
                </form>

                <!-- Categories -->
                <div class="bg-white border border-gray-100 rounded-2xl p-5 mb-4">
                    <h3 class="text-xs font-semibold text-gray-900 mb-3">Kategori</h3>
                    <ul class="space-y-0.5">
                        <li>
                            <a href="{{ route('shop.index', array_merge(request()->except('category', 'page'))) }}"
                               class="text-sm {{ !request('category') ? 'text-primary font-semibold' : 'text-gray-500 hover:text-primary' }} flex justify-between items-center px-2.5 py-1.5 rounded-lg transition">
                                <span>Semua</span>
                                <span class="text-[10px] text-gray-400">{{ $books->total() }}</span>
                            </a>
                        </li>
                        @foreach($categories as $category)
                        <li>
                            <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $category->id])) }}"
                               class="text-sm {{ request('category') == $category->id ? 'text-primary font-semibold' : 'text-gray-500 hover:text-primary' }} flex justify-between items-center px-2.5 py-1.5 rounded-lg transition">
                                <span>{{ $category->name }}</span>
                                <span class="text-[10px] text-gray-400">{{ $category->books_count }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Sort -->
                <div class="bg-white border border-gray-100 rounded-2xl p-5">
                    <h3 class="text-xs font-semibold text-gray-900 mb-3">Urutkan</h3>
                    <ul class="space-y-0.5">
                        @php $sorts = ['' => 'Terbaru', 'price_low' => 'Harga Terendah', 'price_high' => 'Harga Tertinggi']; @endphp
                        @foreach($sorts as $key => $label)
                        <li>
                            <a href="{{ route('shop.index', array_merge(request()->except('page', 'sort'), $key ? ['sort' => $key] : [])) }}"
                               class="text-sm {{ request('sort', '') == $key ? 'text-primary font-semibold' : 'text-gray-500 hover:text-primary' }} block px-2.5 py-1.5 rounded-lg transition">
                                {{ $label }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </aside>

            <!-- Books -->
            <div class="flex-1">
                @if(request('search'))
                    <div class="mb-5 flex items-center gap-2 text-sm text-gray-500">
                        Hasil untuk <strong class="text-gray-900">"{{ request('search') }}"</strong>
                        <a href="{{ route('shop.index') }}" class="text-xs text-primary hover:underline ml-1"><i class="fas fa-times text-[9px]"></i> Hapus</a>
                    </div>
                @endif

                @if($books->isEmpty())
                    <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
                        <i class="fas fa-search text-4xl text-gray-200 mb-4"></i>
                        <h3 class="text-base font-semibold text-gray-600 mb-1">Buku tidak ditemukan</h3>
                        <p class="text-sm text-gray-400 mb-5">Coba kata kunci lain</p>
                        <a href="{{ route('shop.index') }}" class="btn-primary inline-flex items-center gap-2 text-white px-5 py-2.5 rounded-xl text-sm font-medium">Lihat Semua Buku</a>
                    </div>
                @else
                    @php
                        $gradients = ['from-green-50 to-emerald-100','from-orange-50 to-red-50','from-amber-50 to-yellow-50','from-violet-50 to-purple-50','from-pink-50 to-rose-50','from-teal-50 to-cyan-50'];
                    @endphp
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                        @foreach($books as $book)
                        <a href="{{ route('shop.show', $book) }}" class="book-card group block bg-white rounded-2xl overflow-hidden border border-gray-100">
                            <div class="relative bg-gradient-to-br {{ $gradients[$book->id % count($gradients)] }} aspect-[3/4] flex items-center justify-center overflow-hidden">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="absolute inset-0 w-full h-full object-cover">
                                @else
                                    <i class="fas fa-book text-4xl text-gray-600 opacity-20"></i>
                                @endif
                                @if($book->stock <= 0)
                                    <span class="absolute top-2.5 left-2.5 bg-gray-800/80 text-white text-[10px] font-semibold px-2 py-0.5 rounded-md">Habis</span>
                                @endif
                                <div class="cover-overlay absolute inset-0 bg-black/20 flex items-center justify-center">
                                    <span class="bg-white text-gray-900 text-xs font-medium px-3.5 py-1.5 rounded-lg">Lihat Detail</span>
                                </div>
                            </div>
                            <div class="p-3.5">
                                <p class="text-[11px] text-gray-400 mb-0.5">{{ $book->author }}</p>
                                <h3 class="text-sm font-semibold text-gray-900 leading-tight line-clamp-2 group-hover:text-primary transition mb-2">{{ $book->title }}</h3>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-primary">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                                    <span class="text-[10px] text-gray-400">{{ $book->category->name ?? '' }}</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $books->links('pagination::tailwind') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
