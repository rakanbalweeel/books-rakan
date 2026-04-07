@extends('layouts.user')

@section('title', 'Checkout')

@section('content')
<!-- Breadcrumb -->
<div class="bg-cream py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-sm text-gray-500">
            <a href="/" class="hover:text-primary">Beranda</a>
            <span class="mx-2">/</span>
            <a href="{{ route('cart.index') }}" class="hover:text-primary">Keranjang</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">Checkout</span>
        </nav>
    </div>
</div>

<section class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-playfair text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

        @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Shipping Info -->
                <div class="lg:w-7/12">
                    <div class="bg-white border border-gray-100 rounded-2xl p-6 mb-6">
                        <h3 class="font-semibold text-gray-900 mb-5 flex items-center gap-2">
                            <i class="fas fa-truck text-primary"></i> Informasi Pengiriman
                        </h3>

                        <div class="space-y-5">
                            <div>
                                <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Pengiriman <span class="text-red-500">*</span></label>
                                <textarea name="shipping_address" id="shipping_address" rows="3" required
                                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition text-sm resize-none"
                                          placeholder="Masukkan alamat lengkap pengiriman...">{{ old('shipping_address') }}</textarea>
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon <span class="text-red-500">*</span></label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition text-sm"
                                       placeholder="08xxxxxxxxxx">
                            </div>

                            <div>
                                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                                <textarea name="notes" id="notes" rows="2"
                                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition text-sm resize-none"
                                          placeholder="Catatan khusus untuk pesanan...">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white border border-gray-100 rounded-2xl p-6">
                        <h3 class="font-semibold text-gray-900 mb-5 flex items-center gap-2">
                            <i class="fas fa-credit-card text-primary"></i> Metode Pembayaran
                        </h3>

                        <div class="border-2 border-primary rounded-xl p-4 bg-primary/5">
                            <div class="flex items-center gap-3">
                                <div class="w-5 h-5 border-2 border-primary rounded-full flex items-center justify-center">
                                    <div class="w-2.5 h-2.5 bg-primary rounded-full"></div>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 text-sm">Bayar di Tempat (COD)</p>
                                    <p class="text-xs text-gray-500 mt-0.5">Bayar saat buku diterima oleh kurir</p>
                                </div>
                                <i class="fas fa-money-bill-wave text-primary ml-auto text-xl"></i>
                            </div>
                        </div>

                        <p class="text-xs text-gray-400 mt-3">
                            <i class="fas fa-info-circle mr-1"></i> Pembayaran dilakukan secara tunai kepada kurir saat buku sampai di alamat Anda.
                        </p>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:w-5/12">
                    <div class="bg-white border border-gray-100 rounded-2xl p-6 sticky top-24">
                        <h3 class="font-semibold text-gray-900 text-lg mb-5">Ringkasan Pesanan</h3>

                        <div class="space-y-4 pb-4 border-b border-gray-100 max-h-72 overflow-y-auto">
                            @foreach($cart->items as $item)
                            <div class="flex items-center gap-3">
                                @php
                                    $gradients = ['from-green-100 to-green-200','from-orange-100 to-red-100','from-yellow-100 to-amber-100','from-purple-100 to-indigo-100'];
                                    $icons = ['fa-book','fa-book-open','fa-feather-pointed','fa-wand-magic-sparkles'];
                                    $gradient = $gradients[$item->book->id % count($gradients)];
                                    $icon = $icons[$item->book->id % count($icons)];
                                @endphp
                                <div class="w-12 h-14 bg-gradient-to-br {{ $gradient }} rounded-lg flex items-center justify-center shrink-0 overflow-hidden">
                                    @if($item->book->cover_image)
                                        <img src="{{ asset('storage/' . $item->book->cover_image) }}" alt="{{ $item->book->title }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fas {{ $icon }} text-sm text-gray-500 opacity-50"></i>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $item->book->title }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->book->price, 0, ',', '.') }}</p>
                                </div>
                                <span class="text-sm font-semibold text-gray-900 shrink-0">Rp {{ number_format($item->book->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                            @endforeach
                        </div>

                        <div class="space-y-3 py-4 border-b border-gray-100">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Subtotal</span>
                                <span class="text-gray-900">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Ongkos Kirim</span>
                                <span class="text-green-600">Gratis</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Metode Bayar</span>
                                <span class="text-gray-900">COD</span>
                            </div>
                        </div>

                        <div class="flex justify-between pt-4 mb-6">
                            <span class="font-semibold text-gray-900">Total Bayar</span>
                            <span class="text-xl font-bold text-primary">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                        </div>

                        <button type="submit"
                                class="btn-primary w-full text-center text-white py-3 rounded-lg font-medium text-sm shadow-lg shadow-red-200">
                            <i class="fas fa-check mr-2"></i> Buat Pesanan
                        </button>

                        <p class="text-xs text-gray-400 text-center mt-3">
                            Dengan memesan, Anda menyetujui syarat & ketentuan kami
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
