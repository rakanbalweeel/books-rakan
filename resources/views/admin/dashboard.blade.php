@extends('layouts.admin')
@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang kembali, ' . auth()->user()->name)

@section('content')
<!-- Welcome Banner -->
<div class="relative overflow-hidden bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-2xl p-7 mb-7">
    <div class="absolute top-0 right-0 w-64 h-64 bg-primary/10 rounded-full -translate-y-1/2 translate-x-1/3 blur-3xl"></div>
    <div class="absolute bottom-0 left-1/3 w-40 h-40 bg-blue-500/10 rounded-full translate-y-1/2 blur-2xl"></div>
    <div class="relative z-10 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white mb-1">Selamat datang di WellBooks Admin</h2>
            <p class="text-slate-400 text-sm">Pantau performa toko dan kelola operasional dengan mudah.</p>
        </div>
        <div class="hidden md:flex items-center gap-2">
            <span class="text-xs text-slate-400"><i class="far fa-calendar mr-1"></i>{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-7">
    <div class="group bg-white rounded-2xl p-5 border border-slate-100 hover:shadow-lg hover:shadow-blue-500/5 hover:-translate-y-0.5 transition-all duration-200">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                <i class="fas fa-layer-group text-white text-sm"></i>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="text-[10px] text-slate-400 hover:text-primary transition opacity-0 group-hover:opacity-100">
                Lihat <i class="fas fa-arrow-right text-[8px]"></i>
            </a>
        </div>
        <p class="text-2xl font-extrabold text-slate-900">{{ $stats['total_categories'] }}</p>
        <p class="text-xs text-slate-400 mt-0.5">Total Kategori</p>
    </div>

    <div class="group bg-white rounded-2xl p-5 border border-slate-100 hover:shadow-lg hover:shadow-emerald-500/5 hover:-translate-y-0.5 transition-all duration-200">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/20">
                <i class="fas fa-book text-white text-sm"></i>
            </div>
            <a href="{{ route('admin.books.index') }}" class="text-[10px] text-slate-400 hover:text-primary transition opacity-0 group-hover:opacity-100">
                Lihat <i class="fas fa-arrow-right text-[8px]"></i>
            </a>
        </div>
        <p class="text-2xl font-extrabold text-slate-900">{{ $stats['total_books'] }}</p>
        <p class="text-xs text-slate-400 mt-0.5">Total Buku</p>
    </div>

    <div class="group bg-white rounded-2xl p-5 border border-slate-100 hover:shadow-lg hover:shadow-violet-500/5 hover:-translate-y-0.5 transition-all duration-200">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-gradient-to-br from-violet-500 to-violet-600 rounded-xl flex items-center justify-center shadow-lg shadow-violet-500/20">
                <i class="fas fa-users text-white text-sm"></i>
            </div>
            <a href="{{ route('admin.users.index') }}" class="text-[10px] text-slate-400 hover:text-primary transition opacity-0 group-hover:opacity-100">
                Lihat <i class="fas fa-arrow-right text-[8px]"></i>
            </a>
        </div>
        <p class="text-2xl font-extrabold text-slate-900">{{ $stats['total_users'] }}</p>
        <p class="text-xs text-slate-400 mt-0.5">Total User</p>
    </div>

    <div class="group bg-white rounded-2xl p-5 border border-slate-100 hover:shadow-lg hover:shadow-amber-500/5 hover:-translate-y-0.5 transition-all duration-200">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/20">
                <i class="fas fa-shopping-cart text-white text-sm"></i>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-[10px] text-slate-400 hover:text-primary transition opacity-0 group-hover:opacity-100">
                Lihat <i class="fas fa-arrow-right text-[8px]"></i>
            </a>
        </div>
        <p class="text-2xl font-extrabold text-slate-900">{{ $stats['total_orders'] }}</p>
        <p class="text-xs text-slate-400 mt-0.5">Total Pesanan</p>
    </div>
</div>

<!-- Revenue & Pending Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-7">
    <div class="lg:col-span-2 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/3"></div>
        <div class="relative z-10">
            <div class="flex items-center gap-2 mb-1">
                <i class="fas fa-wallet text-emerald-200"></i>
                <span class="text-sm font-medium text-emerald-100">Total Pendapatan</span>
            </div>
            <p class="text-3xl font-extrabold tracking-tight">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
            <p class="text-xs text-emerald-200 mt-1">Dari pesanan yang telah selesai</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-100 flex flex-col justify-between">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <div class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Menunggu</span>
            </div>
            <p class="text-3xl font-extrabold text-slate-900">{{ $stats['pending_orders'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Pesanan perlu diproses</p>
        </div>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
           class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-primary hover:text-primary-dark transition">
            Proses Sekarang <i class="fas fa-arrow-right text-[9px]"></i>
        </a>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <div class="px-6 py-5 flex items-center justify-between border-b border-slate-100">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Pesanan Terbaru</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">Daftar pesanan terakhir yang masuk</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-primary hover:text-primary-dark transition flex items-center gap-1">
            Lihat Semua <i class="fas fa-arrow-right text-[9px]"></i>
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. Order</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Customer</th>
                    <th class="px-6 py-3.5 text-right text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-3.5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($recentOrders as $order)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-slate-900 hover:text-primary transition text-[13px]">{{ $order->order_number }}</a>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 bg-slate-100 rounded-lg flex items-center justify-center text-slate-500 text-[10px] font-bold">
                                {{ strtoupper(substr($order->user->name ?? '?', 0, 1)) }}
                            </div>
                            <span class="text-[13px] text-slate-600">{{ $order->user->name ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right font-semibold text-slate-900 text-[13px]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        @php
                            $statusStyles = [
                                'pending' => 'bg-amber-50 text-amber-600 border-amber-200',
                                'processing' => 'bg-blue-50 text-blue-600 border-blue-200',
                                'completed' => 'bg-emerald-50 text-emerald-600 border-emerald-200',
                                'cancelled' => 'bg-red-50 text-red-600 border-red-200',
                            ];
                            $statusLabels = ['pending' => 'Menunggu', 'processing' => 'Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold border {{ $statusStyles[$order->status] ?? '' }}">
                            {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-[13px] text-slate-400">{{ $order->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center mb-3">
                                <i class="fas fa-shopping-cart text-slate-300"></i>
                            </div>
                            <p class="text-sm text-slate-400">Belum ada pesanan</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
