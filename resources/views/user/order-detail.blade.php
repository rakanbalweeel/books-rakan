@extends('layouts.user')

@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-3xl">
    <!-- Back -->
    <a href="{{ route('user.orders') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-primary transition mb-5">
        <i class="fas fa-arrow-left text-[10px]"></i> Kembali ke Pesanan
    </a>

    @php
        $statusMap = [
            'pending' => ['bg-amber-50 text-amber-600', 'fa-clock', 'Menunggu'],
            'processing' => ['bg-blue-50 text-blue-600', 'fa-spinner', 'Diproses'],
            'completed' => ['bg-emerald-50 text-emerald-600', 'fa-check-circle', 'Selesai'],
            'cancelled' => ['bg-red-50 text-red-500', 'fa-times-circle', 'Dibatalkan'],
        ];
        [$sClass, $sIcon, $sLabel] = $statusMap[$order->status];
    @endphp

    <!-- Order Header -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[11px] text-gray-400">Nomor Pesanan</p>
                <h2 class="text-lg font-bold text-gray-900 mt-0.5">{{ $order->order_number }}</h2>
                <p class="text-[11px] text-gray-400 mt-1">
                    <i class="far fa-calendar text-[9px]"></i> {{ $order->created_at->format('d M Y, H:i') }} · {{ $order->items->count() }} item
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('user.orders.invoice', $order) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-gray-900 hover:bg-gray-800 text-white text-[11px] font-medium px-3 py-1.5 rounded-lg transition">
                    <i class="fas fa-file-invoice text-[9px]"></i> Invoice
                </a>
                <span class="inline-flex items-center gap-1 {{ $sClass }} text-[11px] font-semibold px-3 py-1.5 rounded-lg">
                    <i class="fas {{ $sIcon }} text-[9px]"></i> {{ $sLabel }}
                </span>
            </div>
        </div>

        <!-- Quick Info -->
        <div class="grid grid-cols-3 gap-4 mt-5 pt-5 border-t border-gray-50">
            <div>
                <p class="text-[10px] text-gray-400">Pembayaran</p>
                <p class="text-sm font-medium text-gray-900 mt-0.5">COD</p>
            </div>
            <div>
                <p class="text-[10px] text-gray-400">Penerima</p>
                <p class="text-sm font-medium text-gray-900 mt-0.5">{{ $order->user->name }}</p>
            </div>
            <div>
                <p class="text-[10px] text-gray-400">Total</p>
                <p class="text-sm font-bold text-primary mt-0.5">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden mb-5">
        <div class="px-6 py-4 border-b border-gray-50 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-900">Daftar Buku</h3>
            <span class="text-[11px] text-gray-400">{{ $order->items->count() }} item</span>
        </div>

        @foreach($order->items as $item)
        @php
            $gradients = ['from-green-100 to-green-200','from-orange-100 to-red-100','from-yellow-100 to-amber-100','from-purple-100 to-indigo-100'];
        @endphp
        <div class="px-6 py-3.5 border-b border-gray-50 last:border-0 flex items-center gap-4">
            <div class="w-11 h-14 bg-gradient-to-br {{ $gradients[$item->book_id % count($gradients)] }} rounded-lg flex items-center justify-center shrink-0 overflow-hidden">
                @if($item->book && $item->book->cover_image)
                    <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="w-full h-full object-cover">
                @else
                    <i class="fas fa-book text-[10px] text-gray-500 opacity-30"></i>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-900 truncate">{{ $item->book->title ?? 'Buku dihapus' }}</p>
                <p class="text-xs text-gray-400">{{ $item->book->author ?? '-' }}</p>
            </div>
            <div class="text-right shrink-0">
                <p class="text-[11px] text-gray-400">{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                <p class="text-sm font-bold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
            </div>
        </div>
        @endforeach

        <div class="px-6 py-4 bg-[#f9f9fb]">
            <div class="flex justify-between items-center">
                <span class="text-sm font-semibold text-gray-900">Total Pembayaran</span>
                <span class="text-lg font-bold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Shipping Info -->
    <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-50">
            <h3 class="text-sm font-semibold text-gray-900">Informasi Pengiriman</h3>
        </div>
        <div class="p-6 space-y-3 text-sm">
            <div class="flex gap-8">
                <span class="text-gray-400 w-16 shrink-0">Nama</span>
                <span class="text-gray-900 font-medium">{{ $order->user->name }}</span>
            </div>
            <div class="flex gap-8">
                <span class="text-gray-400 w-16 shrink-0">Alamat</span>
                <span class="text-gray-900 font-medium">{{ $order->shipping_address }}</span>
            </div>
            @if($order->phone)
            <div class="flex gap-8">
                <span class="text-gray-400 w-16 shrink-0">Telepon</span>
                <span class="text-gray-900 font-medium">{{ $order->phone }}</span>
            </div>
            @endif
            @if($order->notes)
            <div class="flex gap-8">
                <span class="text-gray-400 w-16 shrink-0">Catatan</span>
                <span class="text-gray-900 font-medium">{{ $order->notes }}</span>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
