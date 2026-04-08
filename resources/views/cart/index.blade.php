@extends('layouts.user')

@section('title', 'Keranjang Belanja')

@section('content')
    @if(!$cart || $cart->items->isEmpty())
        <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
            <i class="fas fa-bag-shopping text-4xl text-gray-200 mb-4"></i>
            <h3 class="text-base font-semibold text-gray-600 mb-1">Keranjang Anda kosong</h3>
            <p class="text-sm text-gray-400 mb-5">Tambahkan buku favorit ke keranjang</p>
            <a href="{{ route('shop.index') }}" class="btn-primary inline-flex items-center gap-2 text-white px-5 py-2.5 rounded-xl text-sm font-medium">
                <i class="fas fa-bag-shopping text-xs"></i> Mulai Belanja
            </a>
        </div>
    @else
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Cart Items -->
            <div class="lg:w-8/12">
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden">
                    @foreach($cart->items as $item)
                    @php
                        $gradients = ['from-green-100 to-green-200','from-orange-100 to-red-100','from-yellow-100 to-amber-100','from-purple-100 to-indigo-100'];
                    @endphp
                    <div class="flex items-center gap-4 px-5 py-4 border-b border-gray-50 last:border-0">
                        <!-- Cover -->
                        <div class="w-14 h-[72px] bg-gradient-to-br {{ $gradients[$item->book->id % count($gradients)] }} rounded-lg flex items-center justify-center shrink-0 overflow-hidden">
                            @if($item->book->cover_image)
                                <img src="{{ asset('storage/' . $item->book->cover_image) }}" alt="{{ $item->book->title }}" class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-book text-sm text-gray-500 opacity-30"></i>
                            @endif
                        </div>

                        <!-- Info -->
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('shop.show', $item->book) }}" class="text-sm font-semibold text-gray-900 hover:text-primary transition line-clamp-1">{{ $item->book->title }}</a>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $item->book->author }}</p>
                            <p class="text-sm font-bold text-primary mt-1">Rp {{ number_format($item->book->price, 0, ',', '.') }}</p>
                        </div>

                        <!-- Quantity -->
                        <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center border border-gray-200 rounded-lg overflow-hidden shrink-0">
                            @csrf
                            @method('PATCH')
                            <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}"
                                    class="w-8 h-8 flex items-center justify-center text-gray-400 hover:bg-gray-50 text-[10px] transition">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="w-8 h-8 flex items-center justify-center text-xs font-bold border-x border-gray-200 text-gray-900">{{ $item->quantity }}</span>
                            <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}"
                                    class="w-8 h-8 flex items-center justify-center text-gray-400 hover:bg-gray-50 text-[10px] transition">
                                <i class="fas fa-plus"></i>
                            </button>
                        </form>

                        <!-- Subtotal -->
                        <div class="text-right shrink-0 w-28">
                            <p class="text-sm font-bold text-gray-900">Rp {{ number_format($item->book->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>

                        <!-- Delete -->
                        <form action="{{ route('cart.remove', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-8 h-8 flex items-center justify-center text-gray-300 hover:text-red-500 rounded-lg transition" title="Hapus">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>

                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-primary transition mt-4">
                    <i class="fas fa-arrow-left text-[10px]"></i> Lanjut Belanja
                </a>
            </div>

            <!-- Order Summary -->
            <div class="lg:w-4/12">
                <div class="bg-white border border-gray-100 rounded-2xl p-6 sticky top-24">
                    <h3 class="font-semibold text-gray-900 text-sm mb-4">Ringkasan Pesanan</h3>

                    <div class="space-y-2.5 pb-4 border-b border-gray-100">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Subtotal ({{ $cart->totalItems }} buku)</span>
                            <span class="text-gray-900 font-medium">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Ongkos Kirim</span>
                            <span class="text-emerald-600 font-medium text-xs">Gratis</span>
                        </div>
                    </div>

                    <div class="flex justify-between pt-4 mb-5">
                        <span class="font-semibold text-gray-900 text-sm">Total</span>
                        <span class="text-lg font-bold text-primary">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}"
                       class="w-full block text-center bg-gray-900 hover:bg-gray-800 text-white py-3 rounded-xl font-medium text-sm transition">
                        Checkout Sekarang
                    </a>

                    <p class="text-[10px] text-gray-400 text-center mt-3">
                        <i class="fas fa-shield-halved text-emerald-400 text-[9px]"></i> Pembayaran aman & terpercaya
                    </p>
                </div>
            </div>
        </div>
    @endif
@endsection
