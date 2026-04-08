@extends(auth()->check() ? 'layouts.user' : 'layouts.app')

@section('title', $book->title)

@push('styles')
<style>
    .book-card { transition: all 0.25s ease; }
    .book-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,0.06); }
</style>
@endpush

@section('content')
@php
    $gradients = ['from-green-100 to-green-200','from-orange-100 to-red-100','from-yellow-100 to-amber-100','from-purple-100 to-indigo-100','from-pink-100 to-rose-100','from-teal-100 to-cyan-100'];
@endphp

<section class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-400 flex items-center gap-2 mb-8">
            <a href="{{ route('shop.index') }}" class="hover:text-primary transition">Toko</a>
            <i class="fas fa-chevron-right text-[8px] text-gray-300"></i>
            <span class="text-gray-600 truncate max-w-[200px]">{{ $book->title }}</span>
        </nav>

        <div class="flex flex-col lg:flex-row gap-10">
            <!-- Image -->
            <div class="lg:w-5/12">
                <div class="bg-gradient-to-br {{ $gradients[$book->id % count($gradients)] }} rounded-2xl aspect-[3/4] flex items-center justify-center overflow-hidden relative">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="absolute inset-0 w-full h-full object-cover rounded-2xl">
                    @else
                        <i class="fas fa-book text-7xl text-gray-600 opacity-20"></i>
                    @endif
                </div>
            </div>

            <!-- Info -->
            <div class="lg:w-7/12">
                <span class="inline-flex text-xs font-medium text-primary bg-primary/5 px-3 py-1 rounded-lg mb-3">
                    {{ $book->category->name ?? 'Tanpa Kategori' }}
                </span>

                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2 leading-tight">{{ $book->title }}</h1>
                <p class="text-sm text-gray-400 mb-6">oleh <span class="text-gray-600 font-medium">{{ $book->author }}</span></p>

                <!-- Price -->
                <div class="mb-6">
                    <span class="text-2xl font-bold text-primary">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                    @if($book->old_price)
                        <span class="text-sm text-gray-400 line-through ml-2">Rp {{ number_format($book->old_price, 0, ',', '.') }}</span>
                    @endif
                </div>

                <!-- Stock -->
                <div class="flex items-center gap-2 mb-6">
                    @if($book->stock > 0)
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                        <span class="text-sm text-emerald-600 font-medium">Stok tersedia ({{ $book->stock }})</span>
                    @else
                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                        <span class="text-sm text-red-500 font-medium">Stok habis</span>
                    @endif
                </div>

                <!-- Description -->
                @if($book->description)
                <div class="mb-7">
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $book->description }}</p>
                </div>
                @endif

                <!-- Add to Cart -->
                @if($book->stock > 0)
                <div class="flex items-center gap-3 mb-4">
                    <form action="{{ route('cart.add', $book) }}" method="POST" class="flex items-center gap-3">
                        @csrf
                        <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden">
                            <button type="button" onclick="updateQty(-1)" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:bg-gray-50 text-[10px] transition">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $book->stock }}"
                                   class="w-12 h-10 text-center text-sm font-bold text-gray-900 outline-none border-x border-gray-200" readonly>
                            <button type="button" onclick="updateQty(1)" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:bg-gray-50 text-[10px] transition">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white px-6 py-2.5 rounded-xl font-medium text-sm transition flex items-center gap-2">
                            <i class="fas fa-bag-shopping text-xs"></i> Tambah ke Keranjang
                        </button>
                    </form>
                </div>
                <div class="mb-8">
                    <form action="{{ route('checkout.direct', $book) }}" method="POST">
                        @csrf
                        <input type="hidden" name="quantity" id="buyNowQty" value="1">
                        <button type="submit" class="w-full sm:w-auto bg-primary hover:bg-primary-dark text-white px-8 py-2.5 rounded-xl font-medium text-sm transition flex items-center justify-center gap-2">
                            <i class="fas fa-bolt text-xs"></i> Beli Langsung
                        </button>
                    </form>
                </div>
                @else
                <div class="mb-8">
                    <button disabled class="bg-gray-100 text-gray-400 px-6 py-2.5 rounded-xl text-sm cursor-not-allowed">Stok Habis</button>
                </div>
                @endif

                <!-- Info Grid -->
                <div class="grid grid-cols-3 gap-3 pt-6 border-t border-gray-100">
                    <div class="text-center py-3 bg-[#f9f9fb] rounded-xl">
                        <i class="fas fa-truck text-gray-400 text-xs mb-1"></i>
                        <p class="text-[11px] font-medium text-gray-600">COD</p>
                    </div>
                    <div class="text-center py-3 bg-[#f9f9fb] rounded-xl">
                        <i class="fas fa-shield-halved text-gray-400 text-xs mb-1"></i>
                        <p class="text-[11px] font-medium text-gray-600">Original</p>
                    </div>
                    <div class="text-center py-3 bg-[#f9f9fb] rounded-xl">
                        <i class="fas fa-rotate-left text-gray-400 text-xs mb-1"></i>
                        <p class="text-[11px] font-medium text-gray-600">Retur 7 Hari</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Books -->
@if($relatedBooks->isNotEmpty())
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-gray-900">Buku Terkait</h2>
            <a href="{{ route('shop.index') }}" class="text-sm text-primary hover:underline font-medium">Lihat Semua</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($relatedBooks as $related)
            <a href="{{ route('shop.show', $related) }}" class="book-card group block bg-white rounded-2xl overflow-hidden border border-gray-100">
                <div class="relative bg-gradient-to-br {{ $gradients[$related->id % count($gradients)] }} aspect-[3/4] flex items-center justify-center overflow-hidden">
                    @if($related->cover_image)
                        <img src="{{ asset('storage/' . $related->cover_image) }}" alt="{{ $related->title }}" class="absolute inset-0 w-full h-full object-cover">
                    @else
                        <i class="fas fa-book text-4xl text-gray-600 opacity-20"></i>
                    @endif
                </div>
                <div class="p-3.5">
                    <p class="text-[11px] text-gray-400 mb-0.5">{{ $related->author }}</p>
                    <h3 class="text-sm font-semibold text-gray-900 leading-tight line-clamp-2 group-hover:text-primary transition mb-2">{{ $related->title }}</h3>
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
        const buyNow = document.getElementById('buyNowQty');
        if (buyNow) buyNow.value = val;
    }
</script>
@endpush
@endsection
