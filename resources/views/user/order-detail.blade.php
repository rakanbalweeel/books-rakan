@extends('layouts.user')

@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-3xl">
    <!-- Back -->
    <a href="{{ route('user.orders') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-primary font-semibold transition mb-5">
        <i class="fas fa-arrow-left text-[10px]"></i> Kembali ke Pesanan
    </a>

    @php
        $statusMap = [
            'pending' => ['bg-amber-50/80 text-amber-600 border border-amber-200/50', 'fa-clock', 'Menunggu'],
            'processing' => ['bg-blue-50/80 text-blue-600 border border-blue-200/50', 'fa-spinner', 'Diproses'],
            'completed' => ['bg-emerald-50/80 text-emerald-600 border border-emerald-200/50', 'fa-check-circle', 'Selesai'],
            'cancelled' => ['bg-red-50/80 text-red-500 border border-red-200/50', 'fa-times-circle', 'Dibatalkan'],
        ];
        [$sClass, $sIcon, $sLabel] = $statusMap[$order->status];
    @endphp

    <!-- Order Header -->
    <div class="glass-card rounded-3xl p-6 mb-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-primary/5 to-purple-500/5 rounded-full -translate-y-1/2 translate-x-1/3 blur-xl pointer-events-none"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Nomor Pesanan</p>
                <h2 class="text-lg font-extrabold text-slate-800 mt-0.5">{{ $order->order_number }}</h2>
                <p class="text-[11px] text-slate-400 mt-1 font-medium">
                    <i class="far fa-calendar text-[9px]"></i> {{ $order->created_at->format('d M Y, H:i') }} · {{ $order->items->count() }} item
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('user.orders.invoice', $order) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-gradient-to-r from-slate-800 to-slate-900 hover:shadow-lg hover:shadow-slate-900/20 text-white text-[11px] font-bold px-3.5 py-2 rounded-xl transition-all">
                    <i class="fas fa-file-invoice text-[9px]"></i> Invoice
                </a>
                <span class="inline-flex items-center gap-1 {{ $sClass }} text-[11px] font-bold px-3.5 py-2 rounded-xl">
                    <i class="fas {{ $sIcon }} text-[9px]"></i> {{ $sLabel }}
                </span>
            </div>
        </div>

        <!-- Quick Info -->
        <div class="grid grid-cols-3 gap-4 mt-5 pt-5 border-t border-white/40">
            <div>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Pembayaran</p>
                <p class="text-sm font-bold text-slate-800 mt-0.5">COD</p>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Penerima</p>
                <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $order->user->name }}</p>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Total</p>
                <p class="text-sm font-extrabold text-primary mt-0.5">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="glass-card rounded-3xl overflow-hidden mb-5">
        <div class="px-6 py-4 border-b border-white/40 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">Daftar Buku</h3>
            <span class="text-[11px] text-slate-400 font-bold">{{ $order->items->count() }} item</span>
        </div>

        @foreach($order->items as $item)
        @php
            $gradients = ['from-indigo-100 to-purple-100','from-emerald-100 to-teal-100','from-amber-100 to-orange-100','from-violet-100 to-pink-100'];
        @endphp
        <div class="px-6 py-3.5 border-b border-slate-100/60 last:border-0 flex items-center gap-4 hover:bg-white/40 transition">
            <div class="w-11 h-14 bg-gradient-to-br {{ $gradients[$item->book_id % count($gradients)] }} rounded-xl flex items-center justify-center shrink-0 overflow-hidden shadow-sm">
                @if($item->book && $item->book->cover_image)
                    <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="w-full h-full object-cover">
                @else
                    <i class="fas fa-book text-[10px] text-slate-500 opacity-30"></i>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-slate-800 truncate">{{ $item->book->title ?? 'Buku dihapus' }}</p>
                <p class="text-xs text-slate-400 font-medium">{{ $item->book->author ?? '-' }}</p>
            </div>
            <div class="text-right shrink-0">
                <p class="text-[11px] text-slate-400 font-medium">{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                <p class="text-sm font-bold text-slate-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
            </div>
        </div>
        @endforeach

        <div class="px-6 py-4 bg-gradient-to-r from-primary/[0.03] to-purple-500/[0.03]">
            <div class="flex justify-between items-center">
                <span class="text-sm font-bold text-slate-800">Total Pembayaran</span>
                <span class="text-lg font-extrabold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Shipping Info -->
    <div class="glass-card rounded-3xl overflow-hidden">
        <div class="px-6 py-4 border-b border-white/40">
            <h3 class="text-sm font-bold text-slate-800">Informasi Pengiriman</h3>
        </div>
        <div class="p-6 space-y-3.5 text-sm">
            <div class="flex gap-8">
                <span class="text-slate-400 w-16 shrink-0 font-medium">Nama</span>
                <span class="text-slate-800 font-semibold">{{ $order->user->name }}</span>
            </div>
            <div class="flex gap-8">
                <span class="text-slate-400 w-16 shrink-0 font-medium">Alamat</span>
                <span class="text-slate-800 font-semibold">{{ $order->shipping_address }}</span>
            </div>
            @if($order->phone)
            <div class="flex gap-8">
                <span class="text-slate-400 w-16 shrink-0 font-medium">Telepon</span>
                <span class="text-slate-800 font-semibold">{{ $order->phone }}</span>
            </div>
            @endif
            @if($order->notes)
            <div class="flex gap-8">
                <span class="text-slate-400 w-16 shrink-0 font-medium">Catatan</span>
                <span class="text-slate-800 font-semibold">{{ $order->notes }}</span>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
