@extends('layouts.user')

@section('title', 'Dashboard')

@section('content')
<!-- Welcome -->
<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-900">Halo, {{ auth()->user()->name }}! 👋</h2>
    <p class="text-sm text-gray-400 mt-1">{{ now()->translatedFormat('l, d F Y') }} &mdash; Selamat datang kembali</p>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl p-5 border border-gray-100">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-box text-blue-500 text-sm"></i>
            </div>
            <span class="text-[10px] font-medium text-gray-400 uppercase tracking-wide">Total</span>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ $totalOrders }}</p>
        <p class="text-xs text-gray-400 mt-0.5">Pesanan</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-clock text-amber-500 text-sm"></i>
            </div>
            <span class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></span>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ $pendingOrders }}</p>
        <p class="text-xs text-gray-400 mt-0.5">Menunggu</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-emerald-500 text-sm"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ $completedOrders }}</p>
        <p class="text-xs text-gray-400 mt-0.5">Selesai</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center">
                <i class="fas fa-wallet text-primary text-sm"></i>
            </div>
        </div>
        <p class="text-lg font-bold text-gray-900">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-0.5">Total Belanja</p>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <a href="{{ route('shop.index') }}" class="bg-primary hover:bg-primary-dark text-white rounded-2xl p-5 transition flex items-center gap-4 group">
        <div class="w-11 h-11 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
            <i class="fas fa-bag-shopping text-lg"></i>
        </div>
        <div class="flex-1">
            <p class="font-semibold text-sm">Mulai Belanja</p>
            <p class="text-xs text-white/60 mt-0.5">Jelajahi koleksi buku</p>
        </div>
        <i class="fas fa-arrow-right text-white/40 group-hover:translate-x-1 transition-transform"></i>
    </a>

    <a href="{{ route('user.orders') }}" class="bg-white border border-gray-100 rounded-2xl p-5 hover:border-gray-200 transition flex items-center gap-4 group">
        <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center shrink-0">
            <i class="fas fa-clipboard-list text-blue-500 text-lg"></i>
        </div>
        <div class="flex-1">
            <p class="font-semibold text-gray-900 text-sm">Pesanan Saya</p>
            <p class="text-xs text-gray-400 mt-0.5">Riwayat pesanan</p>
        </div>
        <i class="fas fa-arrow-right text-gray-300 group-hover:text-gray-500 group-hover:translate-x-1 transition-all"></i>
    </a>

    <a href="{{ route('user.profile') }}" class="bg-white border border-gray-100 rounded-2xl p-5 hover:border-gray-200 transition flex items-center gap-4 group">
        <div class="w-11 h-11 bg-violet-50 rounded-xl flex items-center justify-center shrink-0">
            <i class="fas fa-user-pen text-violet-500 text-lg"></i>
        </div>
        <div class="flex-1">
            <p class="font-semibold text-gray-900 text-sm">Edit Profil</p>
            <p class="text-xs text-gray-400 mt-0.5">Perbarui informasi</p>
        </div>
        <i class="fas fa-arrow-right text-gray-300 group-hover:text-gray-500 group-hover:translate-x-1 transition-all"></i>
    </a>
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-2xl border border-gray-100">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-900 text-sm">Pesanan Terbaru</h3>
        <a href="{{ route('user.orders') }}" class="text-xs text-primary hover:text-primary-dark font-medium transition">
            Lihat Semua →
        </a>
    </div>

    @if($recentOrders->isEmpty())
        <div class="p-10 text-center">
            <i class="fas fa-box-open text-3xl text-gray-200 mb-3"></i>
            <p class="text-sm text-gray-400">Belum ada pesanan</p>
        </div>
    @else
        @foreach($recentOrders as $order)
        @php
            $statusMap = [
                'pending' => ['bg-amber-50 text-amber-600', 'fa-clock', 'Menunggu'],
                'processing' => ['bg-blue-50 text-blue-600', 'fa-spinner', 'Diproses'],
                'completed' => ['bg-emerald-50 text-emerald-600', 'fa-check', 'Selesai'],
                'cancelled' => ['bg-red-50 text-red-500', 'fa-times', 'Dibatalkan'],
            ];
            [$sClass, $sIcon, $sLabel] = $statusMap[$order->status];
        @endphp
        <a href="{{ route('user.orders.show', $order) }}" class="px-6 py-4 flex items-center justify-between hover:bg-gray-50/50 transition border-b border-gray-50 last:border-0 group">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-[#f5f5f7] rounded-xl flex items-center justify-center">
                    <i class="fas fa-receipt text-gray-400 text-xs"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $order->order_number }}</p>
                    <p class="text-[11px] text-gray-400">{{ $order->created_at->format('d M Y, H:i') }} · {{ $order->items->count() }} item</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1 {{ $sClass }} text-[10px] font-semibold px-2.5 py-1 rounded-lg">
                    <i class="fas {{ $sIcon }} text-[8px]"></i> {{ $sLabel }}
                </span>
                <span class="text-sm font-semibold text-gray-900 hidden sm:block">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                <i class="fas fa-chevron-right text-[10px] text-gray-300 group-hover:translate-x-0.5 transition-transform"></i>
            </div>
        </a>
        @endforeach
    @endif
</div>
@endsection
