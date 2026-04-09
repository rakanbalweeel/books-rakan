@extends('layouts.user')

@section('title', 'Dashboard')

@section('content')
<!-- Welcome Banner -->
<div class="glass-card rounded-3xl p-6 lg:p-8 mb-8 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-primary/10 to-purple-500/10 rounded-full -translate-y-1/2 translate-x-1/3 blur-2xl pointer-events-none"></div>
    <div class="relative">
        <div class="flex items-center gap-3 mb-1">
            <span class="text-2xl">👋</span>
            <h2 class="text-2xl font-extrabold text-slate-800">Halo, {{ auth()->user()->name }}!</h2>
        </div>
        <p class="text-sm text-slate-400 font-medium ml-11">{{ now()->translatedFormat('l, d F Y') }} &mdash; Selamat datang kembali</p>
    </div>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="glass-card rounded-3xl p-5 hover-lift">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                <i class="fas fa-box text-white text-sm"></i>
            </div>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total</span>
        </div>
        <p class="text-2xl font-extrabold text-slate-800">{{ $totalOrders }}</p>
        <p class="text-xs text-slate-400 mt-0.5 font-medium">Pesanan</p>
    </div>

    <div class="glass-card rounded-3xl p-5 hover-lift">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-500/20">
                <i class="fas fa-clock text-white text-sm"></i>
            </div>
            <span class="w-2.5 h-2.5 bg-amber-400 rounded-full animate-pulse"></span>
        </div>
        <p class="text-2xl font-extrabold text-slate-800">{{ $pendingOrders }}</p>
        <p class="text-xs text-slate-400 mt-0.5 font-medium">Menunggu</p>
    </div>

    <div class="glass-card rounded-3xl p-5 hover-lift">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/20">
                <i class="fas fa-check-circle text-white text-sm"></i>
            </div>
        </div>
        <p class="text-2xl font-extrabold text-slate-800">{{ $completedOrders }}</p>
        <p class="text-xs text-slate-400 mt-0.5 font-medium">Selesai</p>
    </div>

    <div class="glass-card rounded-3xl p-5 hover-lift">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-gradient-to-br from-primary to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-primary/20">
                <i class="fas fa-wallet text-white text-sm"></i>
            </div>
        </div>
        <p class="text-lg font-extrabold text-slate-800">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
        <p class="text-xs text-slate-400 mt-0.5 font-medium">Total Belanja</p>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <a href="{{ route('shop.index') }}" class="bg-gradient-to-r from-primary to-purple-600 text-white rounded-3xl p-5 hover:shadow-xl hover:shadow-primary/20 transition-all flex items-center gap-4 group hover:-translate-y-1">
        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shrink-0">
            <i class="fas fa-bag-shopping text-lg"></i>
        </div>
        <div class="flex-1">
            <p class="font-bold text-sm">Mulai Belanja</p>
            <p class="text-xs text-white/60 mt-0.5 font-medium">Jelajahi koleksi buku</p>
        </div>
        <i class="fas fa-arrow-right text-white/40 group-hover:translate-x-1.5 transition-transform"></i>
    </a>

    <a href="{{ route('user.orders') }}" class="glass-card rounded-3xl p-5 hover-lift flex items-center gap-4 group">
        <div class="w-12 h-12 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl flex items-center justify-center shrink-0">
            <i class="fas fa-clipboard-list text-blue-500 text-lg"></i>
        </div>
        <div class="flex-1">
            <p class="font-bold text-slate-800 text-sm">Pesanan Saya</p>
            <p class="text-xs text-slate-400 mt-0.5 font-medium">Riwayat pesanan</p>
        </div>
        <i class="fas fa-arrow-right text-slate-300 group-hover:text-primary group-hover:translate-x-1.5 transition-all"></i>
    </a>

    <a href="{{ route('user.profile') }}" class="glass-card rounded-3xl p-5 hover-lift flex items-center gap-4 group">
        <div class="w-12 h-12 bg-gradient-to-br from-violet-50 to-purple-100 rounded-2xl flex items-center justify-center shrink-0">
            <i class="fas fa-user-pen text-violet-500 text-lg"></i>
        </div>
        <div class="flex-1">
            <p class="font-bold text-slate-800 text-sm">Edit Profil</p>
            <p class="text-xs text-slate-400 mt-0.5 font-medium">Perbarui informasi</p>
        </div>
        <i class="fas fa-arrow-right text-slate-300 group-hover:text-primary group-hover:translate-x-1.5 transition-all"></i>
    </a>
</div>

<!-- Recent Orders -->
<div class="glass-card rounded-3xl overflow-hidden">
    <div class="px-6 py-5 border-b border-white/40 flex items-center justify-between">
        <h3 class="font-bold text-slate-800 text-sm">Pesanan Terbaru</h3>
        <a href="{{ route('user.orders') }}" class="text-xs text-primary hover:text-primary-dark font-bold transition flex items-center gap-1">
            Lihat Semua <i class="fas fa-arrow-right text-[9px]"></i>
        </a>
    </div>

    @if($recentOrders->isEmpty())
        <div class="p-12 text-center">
            <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-box-open text-2xl text-slate-300"></i>
            </div>
            <p class="text-sm text-slate-400 font-medium">Belum ada pesanan</p>
        </div>
    @else
        @foreach($recentOrders as $order)
        @php
            $statusMap = [
                'pending' => ['bg-amber-50/80 text-amber-600 border border-amber-200/50', 'fa-clock', 'Menunggu'],
                'processing' => ['bg-blue-50/80 text-blue-600 border border-blue-200/50', 'fa-spinner', 'Diproses'],
                'completed' => ['bg-emerald-50/80 text-emerald-600 border border-emerald-200/50', 'fa-check', 'Selesai'],
                'cancelled' => ['bg-red-50/80 text-red-500 border border-red-200/50', 'fa-times', 'Dibatalkan'],
            ];
            [$sClass, $sIcon, $sLabel] = $statusMap[$order->status];
        @endphp
        <a href="{{ route('user.orders.show', $order) }}" class="px-6 py-4 flex items-center justify-between hover:bg-white/40 transition border-b border-slate-100/60 last:border-0 group">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 bg-gradient-to-br from-slate-50 to-slate-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-receipt text-slate-400 text-xs"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-800">{{ $order->order_number }}</p>
                    <p class="text-[11px] text-slate-400 font-medium">{{ $order->created_at->format('d M Y, H:i') }} · {{ $order->items->count() }} item</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1 {{ $sClass }} text-[10px] font-bold px-2.5 py-1 rounded-lg">
                    <i class="fas {{ $sIcon }} text-[8px]"></i> {{ $sLabel }}
                </span>
                <span class="text-sm font-bold text-slate-800 hidden sm:block">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                <i class="fas fa-chevron-right text-[10px] text-slate-300 group-hover:translate-x-0.5 group-hover:text-primary transition-all"></i>
            </div>
        </a>
        @endforeach
    @endif
</div>
@endsection
