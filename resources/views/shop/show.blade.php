@extends(auth()->check() ? 'layouts.user' : 'layouts.app')

@section('title', $book->title)

@push('styles')
<style>
    .qty-btn { transition: all 0.2s ease; }
    .qty-btn:hover { background-color: #1e293b; color: white; }
    .add-cart-btn { background: linear-gradient(135deg, #1e293b, #334155); transition: all 0.3s ease; }
    .add-cart-btn:hover { background: linear-gradient(135deg, #0f172a, #1e293b); transform: translateY(-2px); box-shadow: 0 8px 25px rgba(15, 23, 42, 0.3); }
</style>
@endpush

@section('content')
@php
    $gradients = ['from-green-100 to-green-200','from-orange-100 to-red-100','from-yellow-100 to-amber-100','from-purple-100 to-indigo-100','from-pink-100 to-rose-100','from-teal-100 to-cyan-100','from-blue-100 to-blue-200','from-sky-100 to-sky-200'];
    $icons = ['fa-book','fa-book-open','fa-feather-pointed','fa-wand-magic-sparkles','fa-tree','fa-heart','fa-star','fa-gem'];
@endphp

<!-- Breadcrumb -->
<div class="bg-cream py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-sm text-gray-500">
            <a href="/" class="hover:text-primary">Beranda</a>
            <span class="mx-2">/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-primary">Toko</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">{{ $book->title }}</span>
        </nav>
    </div>
</div>

<!-- Book Detail -->
<section class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-10">
            <!-- Book Image -->
            <div class="lg:w-5/12">
                @php
                    $gradient = $gradients[$book->id % count($gradients)];
                    $icon = $icons[$book->id % count($icons)];
                @endphp
                <div class="bg-gradient-to-br {{ $gradient }} rounded-2xl aspect-[3/4] flex items-center justify-center overflow-hidden relative">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="absolute inset-0 w-full h-full object-cover rounded-2xl">
                    @else
                        <i class="fas {{ $icon }} text-8xl text-gray-600 opacity-40"></i>
                    @endif
                </div>
            </div>

            <!-- Book Info -->
            <div class="lg:w-7/12">
                <span class="inline-block bg-primary/10 text-primary text-xs font-semibold px-3 py-1 rounded-full mb-3">{{ $book->category->name ?? 'Tanpa Kategori' }}</span>
                <h1 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900 mb-3">{{ $book->title }}</h1>
                <p class="text-gray-500 text-sm mb-4">oleh <span class="font-semibold text-gray-700">{{ $book->author }}</span></p>

                <!-- Price -->
                <div class="flex items-center gap-3 mb-6">
                    @if($book->old_price)
                        <span class="text-lg text-gray-400 line-through">Rp {{ number_format($book->old_price, 0, ',', '.') }}</span>
                        <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-1 rounded">
                            -{{ round((($book->old_price - $book->price) / $book->old_price) * 100) }}%
                        </span>
                    @endif
                    <span class="text-2xl font-bold text-primary">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                </div>

                <!-- Stock -->
                <div class="flex items-center gap-2 mb-6">
                    @if($book->stock > 0)
                        <span class="w-2.5 h-2.5 bg-green-500 rounded-full"></span>
                        <span class="text-sm text-green-600 font-medium">Stok tersedia ({{ $book->stock }})</span>
                    @else
                        <span class="w-2.5 h-2.5 bg-red-500 rounded-full"></span>
                        <span class="text-sm text-red-600 font-medium">Stok habis</span>
                    @endif
                </div>

                <!-- Description -->
                @if($book->description)
                <div class="mb-8">
                    <h3 class="font-semibold text-gray-900 text-sm mb-2">Deskripsi</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">{{ $book->description }}</p>
                </div>
                @endif

                <!-- Add to Cart -->
                @if($book->stock > 0)
                <div class="flex flex-wrap items-center gap-3 mb-8">
                    <form action="{{ route('cart.add', $book) }}" method="POST" class="flex items-center gap-3">
                        @csrf
                        <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden bg-white">
                            <button type="button" onclick="updateQty(-1)" class="qty-btn w-11 h-11 flex items-center justify-center text-gray-500 bg-gray-50 border-r border-gray-200">
                                <i class="fas fa-minus text-xs"></i>
                            </button>
                            <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $book->stock }}"
                                   class="w-14 h-11 text-center text-sm font-semibold text-gray-900 outline-none" readonly>
                            <button type="button" onclick="updateQty(1)" class="qty-btn w-11 h-11 flex items-center justify-center text-gray-500 bg-gray-50 border-l border-gray-200">
                                <i class="fas fa-plus text-xs"></i>
                            </button>
                        </div>
                        <button type="submit" class="add-cart-btn text-white px-6 py-3 rounded-xl font-semibold text-sm flex items-center gap-2">
                            <i class="fas fa-shopping-bag"></i> Tambah ke Keranjang
                        </button>
                    </form>
                    <a href="{{ route('checkout.index') }}" class="btn-primary text-white px-6 py-3 rounded-xl font-semibold text-sm inline-flex items-center gap-2">
                        <i class="fas fa-credit-card"></i> Checkout
                    </a>
                </div>
                @else
                <div class="mb-8">
                    <button disabled class="bg-gray-300 text-gray-500 px-8 py-2.5 rounded-lg font-medium text-sm cursor-not-allowed">
                        <i class="fas fa-shopping-bag mr-2"></i> Stok Habis
                    </button>
                </div>
                @endif

                <!-- Info -->
                <div class="border-t border-gray-100 pt-6 space-y-3">
                    <div class="flex items-center gap-3 text-sm text-gray-500">
                        <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center shrink-0">
                            <i class="fas fa-truck text-emerald-500 text-xs"></i>
                        </div>
                        <span>Bayar di Tempat (COD)</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm text-gray-500">
                        <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center shrink-0">
                            <i class="fas fa-shield-halved text-blue-500 text-xs"></i>
                        </div>
                        <span>100% Buku Original</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm text-gray-500">
                        <div class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center shrink-0">
                            <i class="fas fa-rotate-left text-amber-500 text-xs"></i>
                        </div>
                        <span>Pengembalian dalam 7 hari</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Books -->
@if($relatedBooks->isNotEmpty())
<section class="py-14 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-playfair text-2xl font-bold text-gray-900 mb-8">Buku Terkait</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($relatedBooks as $related)
            @php
                $rGradient = $gradients[$related->id % count($gradients)];
                $rIcon = $icons[$related->id % count($icons)];
            @endphp
            <a href="{{ route('shop.show', $related) }}" class="book-card group cursor-pointer block">
                <div class="relative bg-gradient-to-br {{ $rGradient }} rounded-xl p-6 mb-4 aspect-[3/4] flex items-center justify-center overflow-hidden">
                    @if($related->cover_image)
                        <img src="{{ asset('storage/' . $related->cover_image) }}" alt="{{ $related->title }}" class="absolute inset-0 w-full h-full object-cover rounded-xl">
                    @else
                        <i class="fas {{ $rIcon }} text-6xl text-gray-600 opacity-40 group-hover:scale-110 transition-transform"></i>
                    @endif
                    @if($related->old_price)
                        <span class="absolute top-3 right-3 bg-primary text-white text-[10px] font-bold px-2 py-1 rounded">DISKON</span>
                    @endif
                </div>
                <p class="text-xs text-gray-500 mb-1">{{ $related->author }}</p>
                <h3 class="text-sm font-semibold text-gray-900 mb-2 leading-tight">{{ $related->title }}</h3>
                <div class="flex items-center gap-2">
                    @if($related->old_price)
                        <span class="text-xs text-gray-400 line-through">Rp {{ number_format($related->old_price, 0, ',', '.') }}</span>
                    @endif
                    <span class="text-sm font-bold text-primary">Rp {{ number_format($related->price, 0, ',', '.') }}</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@push('scripts')
<script>
    function updateQty(change) {
        const input = document.getElementById('qty');
        let val = parseInt(input.value) + change;
        const max = parseInt(input.max);
        if (val < 1) val = 1;
        if (val > max) val = max;
        input.value = val;
    }
</script>
@endpush
@endsection
