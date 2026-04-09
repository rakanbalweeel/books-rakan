@extends(auth()->check() ? 'layouts.user' : 'layouts.app')

@section('title', 'Toko')

@push('styles')
<style>
    .book-card { transition: all 0.3s cubic-bezier(.4,0,.2,1); }
    .book-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.06); }
    .book-card .cover-overlay { opacity: 0; transition: all 0.3s ease; }
    .book-card:hover .cover-overlay { opacity: 1; }
    .filter-card { background: rgba(255,255,255,0.85); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.6); box-shadow: 0 4px 24px rgba(0,0,0,0.04); }
</style>
@endpush

@section('content')
<section class="{{ auth()->check() ? '' : 'py-8' }}">
    <div class="{{ auth()->check() ? '' : 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8' }}">
        <div class="flex flex-col lg:flex-row gap-7">
            <!-- Sidebar -->
            <aside class="lg:w-64 shrink-0">
                <!-- Search -->
                <form action="{{ route('shop.index') }}" method="GET" class="mb-5">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku..."
                               class="w-full pl-10 pr-4 py-3 border border-white/40 rounded-2xl focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 text-sm bg-white/80 backdrop-blur-lg transition shadow-sm font-medium placeholder:text-slate-400">
                        <i class="fas fa-search absolute left-3.5 top-3.5 text-slate-400 text-xs"></i>
                    </div>
                    @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                    @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
                </form>

                <!-- Categories -->
                <div class="filter-card rounded-3xl p-5 mb-4">
                    <h3 class="text-xs font-bold text-slate-800 mb-3">Kategori</h3>
                    <ul class="space-y-0.5">
                        <li>
                            <a href="{{ route('shop.index', array_merge(request()->except('category', 'page'))) }}"
                               class="text-sm {{ !request('category') ? 'text-primary font-bold bg-primary/5' : 'text-slate-500 hover:text-primary' }} flex justify-between items-center px-3 py-2 rounded-xl transition">
                                <span>Semua</span>
                                <span class="text-[10px] {{ !request('category') ? 'text-primary/60' : 'text-slate-400' }} font-semibold">{{ $books->total() }}</span>
                            </a>
                        </li>
                        @foreach($categories as $category)
                        <li>
                            <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $category->id])) }}"
                               class="text-sm {{ request('category') == $category->id ? 'text-primary font-bold bg-primary/5' : 'text-slate-500 hover:text-primary' }} flex justify-between items-center px-3 py-2 rounded-xl transition">
                                <span>{{ $category->name }}</span>
                                <span class="text-[10px] {{ request('category') == $category->id ? 'text-primary/60' : 'text-slate-400' }} font-semibold">{{ $category->books_count }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Sort -->
                <div class="filter-card rounded-3xl p-5">
                    <h3 class="text-xs font-bold text-slate-800 mb-3">Urutkan</h3>
                    <ul class="space-y-0.5">
                        @php $sorts = ['' => 'Terbaru', 'price_low' => 'Harga Terendah', 'price_high' => 'Harga Tertinggi']; @endphp
                        @foreach($sorts as $key => $label)
                        <li>
                            <a href="{{ route('shop.index', array_merge(request()->except('page', 'sort'), $key ? ['sort' => $key] : [])) }}"
                               class="text-sm {{ request('sort', '') == $key ? 'text-primary font-bold bg-primary/5' : 'text-slate-500 hover:text-primary' }} block px-3 py-2 rounded-xl transition">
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
                    <div class="mb-5 flex items-center gap-2 text-sm text-slate-500 font-medium">
                        Hasil untuk <strong class="text-slate-800">"{{ request('search') }}"</strong>
                        <a href="{{ route('shop.index') }}" class="text-xs text-primary hover:underline ml-1 font-bold"><i class="fas fa-times text-[9px]"></i> Hapus</a>
                    </div>
                @endif

                @if($books->isEmpty())
                    <div class="text-center py-16 filter-card rounded-3xl">
                        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-search text-2xl text-slate-300"></i>
                        </div>
                        <h3 class="text-base font-bold text-slate-700 mb-1">Buku tidak ditemukan</h3>
                        <p class="text-sm text-slate-400 mb-5 font-medium">Coba kata kunci lain</p>
                        <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 text-white px-5 py-2.5 rounded-xl text-sm font-bold bg-gradient-to-r from-primary to-purple-600 hover:shadow-lg hover:shadow-primary/25 transition-all">Lihat Semua Buku</a>
                    </div>
                @else
                    @php
                        $gradients = ['from-indigo-50 to-purple-100','from-emerald-50 to-teal-100','from-amber-50 to-orange-100','from-violet-50 to-pink-100','from-sky-50 to-blue-100','from-rose-50 to-fuchsia-100'];
                    @endphp
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                        @foreach($books as $book)
                        <a href="{{ route('shop.show', $book) }}" class="book-card group block filter-card rounded-3xl overflow-hidden">
                            <div class="relative bg-gradient-to-br {{ $gradients[$book->id % count($gradients)] }} aspect-[3/4] flex items-center justify-center overflow-hidden">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="absolute inset-0 w-full h-full object-cover">
                                @else
                                    <i class="fas fa-book text-4xl text-slate-600 opacity-20"></i>
                                @endif
                                @if($book->stock <= 0)
                                    <span class="absolute top-3 left-3 bg-slate-800/80 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-lg">Habis</span>
                                @endif
                                <div class="cover-overlay absolute inset-0 bg-gradient-to-t from-black/30 via-black/10 to-transparent flex items-center justify-center">
                                    <span class="bg-white/95 backdrop-blur-sm text-slate-800 text-xs font-bold px-4 py-2 rounded-xl shadow-lg">Lihat Detail</span>
                                </div>
                            </div>
                            <div class="p-4">
                                <p class="text-[11px] text-slate-400 mb-0.5 font-medium">{{ $book->author }}</p>
                                <h3 class="text-sm font-bold text-slate-800 leading-tight line-clamp-2 group-hover:text-primary transition mb-2.5">{{ $book->title }}</h3>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-extrabold text-primary">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                                    <span class="text-[10px] text-slate-400 font-medium bg-slate-50/80 px-2 py-0.5 rounded-md">{{ $book->category->name ?? '' }}</span>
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
