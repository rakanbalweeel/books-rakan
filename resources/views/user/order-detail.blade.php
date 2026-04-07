@extends('layouts.user')

@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-4xl">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-900">{{ $order->order_number }}</h2>
        <a href="{{ route('user.orders') }}" class="text-sm text-gray-500 hover:text-primary transition">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

        @php
            $statusColors = [
                'pending' => 'bg-yellow-100 text-yellow-700',
                'processing' => 'bg-blue-100 text-blue-700',
                'completed' => 'bg-green-100 text-green-700',
                'cancelled' => 'bg-red-100 text-red-700',
            ];
            $statusLabels = [
                'pending' => 'Menunggu',
                'processing' => 'Diproses',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];
        @endphp

        <!-- Order Status -->
        <div class="bg-white border border-gray-100 rounded-2xl p-6 mb-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Nomor Pesanan</p>
                    <p class="font-semibold text-gray-900 text-sm">{{ $order->order_number }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Tanggal Pesanan</p>
                    <p class="font-semibold text-gray-900 text-sm">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Metode Pembayaran</p>
                    <p class="font-semibold text-gray-900 text-sm">Bayar di Tempat (COD)</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Status</p>
                    <span class="inline-block {{ $statusColors[$order->status] }} text-xs font-semibold px-3 py-1 rounded-full">
                        {{ $statusLabels[$order->status] }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-900">Daftar Buku</h3>
            </div>

            @foreach($order->items as $item)
            @php
                $gradients = ['from-green-100 to-green-200','from-orange-100 to-red-100','from-yellow-100 to-amber-100','from-purple-100 to-indigo-100'];
                $icons = ['fa-book','fa-book-open','fa-feather-pointed','fa-wand-magic-sparkles'];
            @endphp
            <div class="px-6 py-4 border-b border-gray-50 flex items-center gap-4">
                <div class="w-14 h-18 bg-gradient-to-br {{ $gradients[$item->book_id % count($gradients)] }} rounded-lg flex items-center justify-center shrink-0 overflow-hidden">
                    @if($item->book && $item->book->cover_image)
                        <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="w-full h-full object-cover">
                    @else
                        <i class="fas {{ $icons[$item->book_id % count($icons)] }} text-lg text-gray-500 opacity-50"></i>
                    @endif
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-900">{{ $item->book->title ?? 'Buku dihapus' }}</p>
                    <p class="text-xs text-gray-500">{{ $item->book->author ?? '-' }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    <p class="text-sm font-bold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                </div>
            </div>
            @endforeach

            <div class="px-6 py-4 bg-gray-50">
                <div class="flex justify-between items-center">
                    <span class="font-semibold text-gray-900">Total</span>
                    <span class="text-xl font-bold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Shipping Info -->
        <div class="bg-white border border-gray-100 rounded-2xl p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Informasi Pengiriman</h3>
            <div class="space-y-3 text-sm">
                <div class="flex items-start gap-3">
                    <i class="fas fa-user text-primary mt-0.5 w-4"></i>
                    <span class="text-gray-700">{{ $order->user->name }}</span>
                </div>
                <div class="flex items-start gap-3">
                    <i class="fas fa-map-marker-alt text-primary mt-0.5 w-4"></i>
                    <span class="text-gray-700">{{ $order->shipping_address }}</span>
                </div>
                @if($order->phone)
                <div class="flex items-start gap-3">
                    <i class="fas fa-phone text-primary mt-0.5 w-4"></i>
                    <span class="text-gray-700">{{ $order->phone }}</span>
                </div>
                @endif
                @if($order->notes)
                <div class="flex items-start gap-3">
                    <i class="fas fa-sticky-note text-primary mt-0.5 w-4"></i>
                    <span class="text-gray-700">{{ $order->notes }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
