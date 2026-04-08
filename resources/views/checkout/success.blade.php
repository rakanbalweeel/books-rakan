@extends('layouts.user')

@section('title', 'Pesanan Berhasil')

@section('content')
<div class="max-w-2xl mx-auto text-center">
    <!-- Success Icon -->
    <div class="w-16 h-16 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-5">
        <i class="fas fa-check text-2xl text-emerald-600"></i>
    </div>

    <h1 class="text-2xl font-bold text-gray-900 mb-2">Pesanan Berhasil!</h1>
    <p class="text-sm text-gray-400 mb-8">Terima kasih telah berbelanja di WellBooks Library</p>

    <!-- Order Summary Card -->
    <div class="bg-white border border-gray-100 rounded-2xl text-left overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-50 flex items-center justify-between">
            <div>
                <p class="text-[11px] text-gray-400">Nomor Pesanan</p>
                <p class="text-sm font-bold text-gray-900">{{ $order->order_number }}</p>
            </div>
            <div class="text-right">
                <p class="text-[11px] text-gray-400">{{ $order->created_at->format('d M Y, H:i') }}</p>
                <span class="inline-flex bg-amber-50 text-amber-600 text-[10px] font-semibold px-2 py-0.5 rounded-md mt-0.5">Menunggu</span>
            </div>
        </div>

        <div class="p-6 space-y-3">
            @foreach($order->items as $item)
            <div class="flex justify-between items-center text-sm">
                <div>
                    <span class="text-gray-900 font-medium">{{ $item->book->title ?? 'Buku dihapus' }}</span>
                    <span class="text-gray-400 ml-1 text-xs">x{{ $item->quantity }}</span>
                </div>
                <span class="font-medium text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>

        <div class="px-6 py-4 bg-[#f9f9fb] border-t border-gray-100 flex justify-between items-center">
            <span class="font-semibold text-gray-900 text-sm">Total</span>
            <span class="text-lg font-bold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>

        <div class="px-6 py-4 border-t border-gray-50 text-sm text-gray-500 space-y-1">
            <p><i class="fas fa-map-marker-alt text-gray-300 text-xs mr-1.5"></i> {{ $order->shipping_address }}</p>
            <p><i class="fas fa-phone text-gray-300 text-xs mr-1.5"></i> {{ $order->phone }}</p>
            @if($order->notes)
                <p><i class="fas fa-sticky-note text-gray-300 text-xs mr-1.5"></i> {{ $order->notes }}</p>
            @endif
        </div>
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
        <a href="{{ route('user.orders.invoice', $order) }}" target="_blank" class="inline-flex items-center gap-2 bg-gray-900 hover:bg-gray-800 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition">
            <i class="fas fa-file-invoice text-xs"></i> Lihat Invoice
        </a>
        <a href="{{ route('user.orders') }}" class="inline-flex items-center gap-2 btn-primary text-white px-5 py-2.5 rounded-xl text-sm font-medium">
            <i class="fas fa-box text-xs"></i> Pesanan Saya
        </a>
        <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 border border-gray-200 text-gray-600 hover:bg-gray-50 px-5 py-2.5 rounded-xl text-sm font-medium transition">
            Lanjut Belanja
        </a>
    </div>
</div>
@endsection
