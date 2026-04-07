@extends('layouts.user')

@section('title', 'Pesanan Berhasil')

@section('content')
<section class="py-16">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <!-- Success Icon -->
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check text-3xl text-green-600"></i>
        </div>

        <h1 class="font-playfair text-3xl font-bold text-gray-900 mb-3">Pesanan Berhasil Dibuat!</h1>
        <p class="text-gray-500 mb-8">Terima kasih telah berbelanja di WellBooks Library. Pesanan Anda sedang diproses.</p>

        <!-- Order Info -->
        <div class="bg-white border border-gray-100 rounded-2xl p-6 text-left mb-8">
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Nomor Pesanan</p>
                    <p class="font-semibold text-gray-900">{{ $order->order_number }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Tanggal</p>
                    <p class="font-semibold text-gray-900">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Metode Pembayaran</p>
                    <p class="font-semibold text-gray-900">Bayar di Tempat (COD)</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Status</p>
                    <span class="inline-block bg-yellow-100 text-yellow-700 text-xs font-semibold px-2 py-1 rounded">Menunggu</span>
                </div>
            </div>

            <h3 class="font-semibold text-gray-900 text-sm mb-3 border-t border-gray-100 pt-4">Detail Pesanan</h3>
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="flex justify-between items-center text-sm">
                    <div>
                        <span class="text-gray-900">{{ $item->book->title ?? 'Buku dihapus' }}</span>
                        <span class="text-gray-400 ml-1">x{{ $item->quantity }}</span>
                    </div>
                    <span class="font-medium text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>

            <div class="flex justify-between items-center text-base font-bold border-t border-gray-100 pt-4 mt-4">
                <span class="text-gray-900">Total</span>
                <span class="text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>

            <div class="border-t border-gray-100 pt-4 mt-4 text-sm">
                <p class="text-gray-500 mb-1"><i class="fas fa-map-marker-alt text-primary mr-1"></i> {{ $order->shipping_address }}</p>
                <p class="text-gray-500"><i class="fas fa-phone text-primary mr-1"></i> {{ $order->phone }}</p>
                @if($order->notes)
                    <p class="text-gray-500 mt-1"><i class="fas fa-sticky-note text-primary mr-1"></i> {{ $order->notes }}</p>
                @endif
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('user.orders') }}" class="btn-primary text-white px-6 py-2.5 rounded-lg text-sm font-medium shadow-lg shadow-red-200">
                <i class="fas fa-box mr-2"></i> Lihat Pesanan Saya
            </a>
            <a href="{{ route('shop.index') }}" class="border border-gray-300 text-gray-700 hover:bg-gray-50 px-6 py-2.5 rounded-lg text-sm font-medium transition">
                <i class="fas fa-shopping-bag mr-2"></i> Lanjut Belanja
            </a>
        </div>
    </div>
</section>
@endsection
