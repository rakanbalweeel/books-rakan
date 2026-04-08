@extends('layouts.user')

@section('title', 'Checkout')

@section('content')
    @if($errors->any())
    <div class="mb-4 bg-red-50 border border-red-100 text-red-600 px-4 py-3 rounded-xl text-sm">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Left Column -->
            <div class="lg:w-7/12 space-y-5">
                <!-- Shipping Info -->
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-50">
                        <h3 class="text-sm font-semibold text-gray-900">Informasi Pengiriman</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label for="shipping_address" class="block text-xs font-medium text-gray-500 mb-1.5">Alamat Pengiriman <span class="text-red-400">*</span></label>
                            <textarea name="shipping_address" id="shipping_address" rows="3" required
                                      class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition text-sm resize-none bg-[#f9f9fb]"
                                      placeholder="Masukkan alamat lengkap pengiriman...">{{ old('shipping_address') }}</textarea>
                        </div>
                        <div>
                            <label for="phone" class="block text-xs font-medium text-gray-500 mb-1.5">Nomor Telepon <span class="text-red-400">*</span></label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition text-sm bg-[#f9f9fb]"
                                   placeholder="08xxxxxxxxxx">
                        </div>
                        <div>
                            <label for="notes" class="block text-xs font-medium text-gray-500 mb-1.5">Catatan (Opsional)</label>
                            <textarea name="notes" id="notes" rows="2"
                                      class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition text-sm resize-none bg-[#f9f9fb]"
                                      placeholder="Catatan khusus untuk pesanan...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-50">
                        <h3 class="text-sm font-semibold text-gray-900">Metode Pembayaran</h3>
                    </div>
                    <div class="p-6">
                        <div class="border border-primary/30 rounded-xl p-4 bg-primary/5 flex items-center gap-3">
                            <div class="w-4 h-4 border-2 border-primary rounded-full flex items-center justify-center shrink-0">
                                <div class="w-2 h-2 bg-primary rounded-full"></div>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Bayar di Tempat (COD)</p>
                                <p class="text-[11px] text-gray-400 mt-0.5">Bayar saat buku diterima</p>
                            </div>
                            <i class="fas fa-money-bill-wave text-primary text-lg"></i>
                        </div>
                        <p class="text-[11px] text-gray-400 mt-3">
                            <i class="fas fa-info-circle text-[9px] mr-1"></i> Pembayaran dilakukan secara tunai saat buku sampai.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:w-5/12">
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden sticky top-24">
                    <div class="px-6 py-4 border-b border-gray-50">
                        <h3 class="text-sm font-semibold text-gray-900">Ringkasan Pesanan</h3>
                    </div>

                    <div class="p-6">
                        <div class="space-y-3 pb-4 border-b border-gray-50 max-h-64 overflow-y-auto">
                            @foreach($cart->items as $item)
                            @php
                                $gradients = ['from-green-100 to-green-200','from-orange-100 to-red-100','from-yellow-100 to-amber-100','from-purple-100 to-indigo-100'];
                            @endphp
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-13 bg-gradient-to-br {{ $gradients[$item->book->id % count($gradients)] }} rounded-lg flex items-center justify-center shrink-0 overflow-hidden">
                                    @if($item->book->cover_image)
                                        <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fas fa-book text-[10px] text-gray-500 opacity-30"></i>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $item->book->title }}</p>
                                    <p class="text-[11px] text-gray-400">{{ $item->quantity }} x Rp {{ number_format($item->book->price, 0, ',', '.') }}</p>
                                </div>
                                <span class="text-sm font-semibold text-gray-900 shrink-0">Rp {{ number_format($item->book->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                            @endforeach
                        </div>

                        <div class="space-y-2 py-4 border-b border-gray-50 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Subtotal</span>
                                <span class="text-gray-900 font-medium">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Ongkos Kirim</span>
                                <span class="text-emerald-600 font-medium text-xs">Gratis</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Metode Bayar</span>
                                <span class="text-gray-900 font-medium">COD</span>
                            </div>
                        </div>

                        <div class="flex justify-between pt-4 mb-5">
                            <span class="font-semibold text-gray-900 text-sm">Total Bayar</span>
                            <span class="text-lg font-bold text-primary">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                        </div>

                        <button type="submit" class="btn-primary w-full text-center text-white py-3 rounded-xl font-medium text-sm">
                            Buat Pesanan
                        </button>

                        <p class="text-[10px] text-gray-400 text-center mt-3">
                            Dengan memesan, Anda menyetujui syarat & ketentuan kami
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
