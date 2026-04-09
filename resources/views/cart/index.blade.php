@extends('layouts.user')

@section('title', 'Keranjang Belanja')

@section('content')
    @if(!$cart || $cart->items->isEmpty())
        <div class="text-center py-16 glass-card rounded-3xl">
            <div class="w-16 h-16 bg-gradient-to-br from-slate-50 to-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-bag-shopping text-2xl text-slate-300"></i>
            </div>
            <h3 class="text-base font-bold text-slate-700 mb-1">Keranjang Anda kosong</h3>
            <p class="text-sm text-slate-400 mb-5 font-medium">Tambahkan buku favorit ke keranjang</p>
            <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 text-white px-5 py-2.5 rounded-xl text-sm font-bold bg-gradient-to-r from-primary to-purple-600 hover:shadow-lg hover:shadow-primary/25 transition-all">
                <i class="fas fa-bag-shopping text-xs"></i> Mulai Belanja
            </a>
        </div>
    @else
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Cart Items -->
            <div class="lg:w-8/12">
                <div class="glass-card rounded-3xl overflow-hidden">
                    @foreach($cart->items as $item)
                    @php
                        $gradients = ['from-indigo-100 to-purple-100','from-emerald-100 to-teal-100','from-amber-100 to-orange-100','from-violet-100 to-pink-100'];
                    @endphp
                    <div class="flex items-center gap-4 px-5 py-4 border-b border-slate-100/60 last:border-0 hover:bg-white/40 transition">
                        <!-- Cover -->
                        <div class="w-14 h-[72px] bg-gradient-to-br {{ $gradients[$item->book->id % count($gradients)] }} rounded-xl flex items-center justify-center shrink-0 overflow-hidden shadow-sm">
                            @if($item->book->cover_image)
                                <img src="{{ asset('storage/' . $item->book->cover_image) }}" alt="{{ $item->book->title }}" class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-book text-sm text-slate-500 opacity-30"></i>
                            @endif
                        </div>

                        <!-- Info -->
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('shop.show', $item->book) }}" class="text-sm font-bold text-slate-800 hover:text-primary transition line-clamp-1">{{ $item->book->title }}</a>
                            <p class="text-xs text-slate-400 mt-0.5 font-medium">{{ $item->book->author }}</p>
                            <p class="text-sm font-extrabold text-primary mt-1">Rp {{ number_format($item->book->price, 0, ',', '.') }}</p>
                        </div>

                        <!-- Quantity -->
                        <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center border border-slate-200/60 rounded-xl overflow-hidden shrink-0 bg-white/60">
                            @csrf
                            @method('PATCH')
                            <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}"
                                    class="w-9 h-9 flex items-center justify-center text-slate-400 hover:bg-slate-50 hover:text-primary text-[10px] transition">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="w-9 h-9 flex items-center justify-center text-xs font-bold border-x border-slate-200/60 text-slate-800">{{ $item->quantity }}</span>
                            <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}"
                                    class="w-9 h-9 flex items-center justify-center text-slate-400 hover:bg-slate-50 hover:text-primary text-[10px] transition">
                                <i class="fas fa-plus"></i>
                            </button>
                        </form>

                        <!-- Subtotal -->
                        <div class="text-right shrink-0 w-28">
                            <p class="text-sm font-bold text-slate-800">Rp {{ number_format($item->book->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>

                        <!-- Delete -->
                        <form action="{{ route('cart.remove', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-9 h-9 flex items-center justify-center text-slate-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition" title="Hapus">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>

                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-primary font-semibold transition mt-4">
                    <i class="fas fa-arrow-left text-[10px]"></i> Lanjut Belanja
                </a>
            </div>

            <!-- Order Summary -->
            <div class="lg:w-4/12">
                <div class="glass-card rounded-3xl p-6 sticky top-24">
                    <h3 class="font-bold text-slate-800 text-sm mb-5">Ringkasan Pesanan</h3>

                    <div class="space-y-3 pb-5 border-b border-slate-100/60">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-400 font-medium">Subtotal ({{ $cart->totalItems }} buku)</span>
                            <span class="text-slate-800 font-semibold">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-400 font-medium">Ongkos Kirim</span>
                            <span class="text-emerald-600 font-bold text-xs bg-emerald-50 px-2 py-0.5 rounded-md">Gratis</span>
                        </div>
                    </div>

                    <div class="flex justify-between pt-5 mb-6">
                        <span class="font-bold text-slate-800 text-sm">Total</span>
                        <span class="text-lg font-extrabold text-primary">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}"
                       class="w-full block text-center bg-gradient-to-r from-slate-800 to-slate-900 hover:shadow-xl hover:shadow-slate-900/20 text-white py-3.5 rounded-2xl font-bold text-sm transition-all hover:-translate-y-0.5">
                        Checkout Sekarang
                    </a>

                    <p class="text-[10px] text-slate-400 text-center mt-3.5 font-medium">
                        <i class="fas fa-shield-halved text-emerald-400 text-[9px]"></i> Pembayaran aman & terpercaya
                    </p>
                </div>
            </div>
        </div>
    @endif
@endsection
