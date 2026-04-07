@extends('layouts.user')

@section('title', 'Dashboard')

@section('content')
<!-- Welcome -->
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Selamat datang, {{ auth()->user()->name }}! 👋</h2>
    <p class="text-sm text-gray-500 mt-1">Berikut ringkasan aktivitas akun Anda.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-box text-blue-500 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $totalOrders }}</p>
                <p class="text-xs text-gray-500">Total Pesanan</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-yellow-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-clock text-yellow-500 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $pendingOrders }}</p>
                <p class="text-xs text-gray-500">Menunggu Proses</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-500 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $completedOrders }}</p>
                <p class="text-xs text-gray-500">Pesanan Selesai</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center">
                <i class="fas fa-wallet text-primary text-xl"></i>
            </div>
            <div>
                <p class="text-lg font-bold text-gray-900">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500">Total Belanja</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-8">
    <a href="{{ route('shop.index') }}" class="bg-gradient-to-r from-primary to-primary-dark text-white rounded-xl p-5 hover:shadow-lg transition flex items-center gap-4">
        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
            <i class="fas fa-shopping-bag text-xl"></i>
        </div>
        <div>
            <p class="font-semibold">Mulai Belanja</p>
            <p class="text-xs text-white/80">Jelajahi koleksi buku kami</p>
        </div>
        <i class="fas fa-arrow-right ml-auto"></i>
    </a>

    <a href="{{ route('user.orders') }}" class="bg-white border border-gray-100 rounded-xl p-5 hover:shadow-md transition flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-clipboard-list text-blue-500 text-xl"></i>
        </div>
        <div>
            <p class="font-semibold text-gray-900">Pesanan Saya</p>
            <p class="text-xs text-gray-500">Lihat riwayat pesanan</p>
        </div>
        <i class="fas fa-arrow-right ml-auto text-gray-400"></i>
    </a>

    <a href="{{ route('user.profile') }}" class="bg-white border border-gray-100 rounded-xl p-5 hover:shadow-md transition flex items-center gap-4">
        <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-user-cog text-purple-500 text-xl"></i>
        </div>
        <div>
            <p class="font-semibold text-gray-900">Edit Profil</p>
            <p class="text-xs text-gray-500">Perbarui informasi akun</p>
        </div>
        <i class="fas fa-arrow-right ml-auto text-gray-400"></i>
    </a>
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-900"><i class="fas fa-history text-gray-400 mr-2"></i>Pesanan Terbaru</h3>
        <a href="{{ route('user.orders') }}" class="text-sm text-primary hover:underline font-medium">Lihat Semua</a>
    </div>

    @if($recentOrders->isEmpty())
        <div class="p-10 text-center">
            <i class="fas fa-box-open text-4xl text-gray-300 mb-3"></i>
            <p class="text-sm text-gray-500">Belum ada pesanan</p>
            <a href="{{ route('shop.index') }}" class="inline-block mt-3 text-sm text-primary hover:underline font-medium">Mulai Belanja</a>
        </div>
    @else
        <div class="divide-y divide-gray-50">
            @foreach($recentOrders as $order)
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
            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-receipt text-gray-400"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ $order->order_number }}</p>
                        <p class="text-xs text-gray-400">{{ $order->created_at->format('d M Y, H:i') }} &middot; {{ $order->items->count() }} item</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-block {{ $statusColors[$order->status] }} text-[10px] font-semibold px-2.5 py-1 rounded-full">{{ $statusLabels[$order->status] }}</span>
                    <span class="text-sm font-bold text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    <a href="{{ route('user.orders.show', $order) }}" class="text-primary hover:text-primary-dark"><i class="fas fa-chevron-right text-xs"></i></a>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
