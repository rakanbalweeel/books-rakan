@extends('layouts.user')

@section('title', 'Keranjang Belanja')

@section('content')

<section>
    <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Keranjang Belanja</h2>

        @if(!$cart || $cart->items->isEmpty())
            <div class="text-center py-20">
                <i class="fas fa-shopping-bag text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-600">Keranjang Anda kosong</h3>
                <p class="text-sm text-gray-400 mt-1">Mulai belanja dan tambahkan buku ke keranjang Anda</p>
                <a href="{{ route('shop.index') }}" class="inline-block bg-primary hover:bg-primary-dark text-white px-6 py-2.5 rounded-lg text-sm mt-6 transition">
                    <i class="fas fa-shopping-bag mr-2"></i> Mulai Belanja
                </a>
            </div>
        @else
            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Cart Items -->
                <div class="lg:w-8/12">
                    <div class="bg-white border border-gray-100 rounded-xl overflow-hidden">
                        <!-- Header -->
                        <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-3 bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
                            <div class="col-span-6">Produk</div>
                            <div class="col-span-2 text-center">Harga</div>
                            <div class="col-span-2 text-center">Jumlah</div>
                            <div class="col-span-2 text-right">Subtotal</div>
                        </div>

                        @foreach($cart->items as $item)
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 px-6 py-5 border-b border-gray-50 items-center">
                            <!-- Product -->
                            <div class="md:col-span-6 flex items-center gap-4">
                                @php
                                    $gradients = ['from-green-100 to-green-200','from-orange-100 to-red-100','from-yellow-100 to-amber-100','from-purple-100 to-indigo-100','from-pink-100 to-rose-100','from-teal-100 to-cyan-100'];
                                    $icons = ['fa-book','fa-book-open','fa-feather-pointed','fa-wand-magic-sparkles','fa-tree','fa-heart'];
                                    $gradient = $gradients[$item->book->id % count($gradients)];
                                    $icon = $icons[$item->book->id % count($icons)];
                                @endphp
                                <div class="w-16 h-20 bg-gradient-to-br {{ $gradient }} rounded-lg flex items-center justify-center shrink-0 overflow-hidden">
                                    @if($item->book->cover_image)
                                        <img src="{{ asset('storage/' . $item->book->cover_image) }}" alt="{{ $item->book->title }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fas {{ $icon }} text-xl text-gray-500 opacity-50"></i>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('shop.show', $item->book) }}" class="text-sm font-semibold text-gray-900 hover:text-primary transition line-clamp-1">{{ $item->book->title }}</a>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $item->book->author }}</p>
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="md:col-span-2 text-center">
                                <span class="md:hidden text-xs text-gray-500">Harga: </span>
                                <span class="text-sm font-medium text-gray-700">Rp {{ number_format($item->book->price, 0, ',', '.') }}</span>
                            </div>

                            <!-- Quantity -->
                            <div class="md:col-span-2 flex items-center justify-center gap-2">
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}"
                                            class="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-gray-100 text-xs">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <span class="w-10 h-8 flex items-center justify-center text-sm border-x border-gray-300">{{ $item->quantity }}</span>
                                    <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}"
                                            class="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-gray-100 text-xs">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </form>

                                <form action="{{ route('cart.remove', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center text-red-400 hover:text-red-600 transition" title="Hapus">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Subtotal -->
                            <div class="md:col-span-2 text-right">
                                <span class="md:hidden text-xs text-gray-500">Subtotal: </span>
                                <span class="text-sm font-bold text-primary">Rp {{ number_format($item->book->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('shop.index') }}" class="text-sm text-gray-600 hover:text-primary transition">
                            <i class="fas fa-arrow-left mr-1"></i> Lanjut Belanja
                        </a>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:w-4/12">
                    <div class="bg-white border border-gray-100 rounded-xl p-6 sticky top-24">
                        <h3 class="font-semibold text-gray-900 text-lg mb-5">Ringkasan Pesanan</h3>

                        <div class="space-y-3 pb-4 border-b border-gray-100">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Subtotal ({{ $cart->totalItems }} buku)</span>
                                <span class="text-gray-900 font-medium">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Ongkos Kirim</span>
                                <span class="text-green-600 font-medium">Gratis</span>
                            </div>
                        </div>

                        <div class="flex justify-between pt-4 mb-6">
                            <span class="font-semibold text-gray-900">Total</span>
                            <span class="text-xl font-bold text-primary">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ route('checkout.index') }}"
                           class="w-full block text-center bg-primary hover:bg-primary-dark text-white py-3 rounded-lg font-medium text-sm transition">
                            <i class="fas fa-lock mr-2"></i> Checkout
                        </a>

                        <p class="text-xs text-gray-400 text-center mt-3">
                            <i class="fas fa-shield-halved mr-1"></i> Pembayaran aman & terpercaya
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
