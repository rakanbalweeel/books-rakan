@extends('layouts.admin')
@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang kembali, ' . auth()->user()->name)

@section('content')
<!-- Welcome Banner -->
<div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-violet-700 rounded-3xl p-8 mb-8">
    <div class="absolute inset-0">
        <div class="absolute top-0 right-0 w-80 h-80 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/4 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-60 h-60 bg-indigo-400/20 rounded-full translate-y-1/3 -translate-x-1/4 blur-2xl"></div>
        <div class="absolute top-1/2 left-1/2 w-40 h-40 bg-purple-300/10 rounded-full blur-2xl"></div>
    </div>
    <div class="relative z-10 flex items-center justify-between">
        <div>
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-white/80 px-3 py-1.5 rounded-full text-[11px] font-semibold mb-4">
                <i class="fas fa-sparkles text-amber-300"></i>
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
            <h2 class="text-2xl font-extrabold text-white mb-2">Selamat datang di WellBooks Admin</h2>
            <p class="text-indigo-100/80 text-sm max-w-md">Pantau performa toko dan kelola operasional dengan mudah dari satu dashboard.</p>
        </div>
        <div class="hidden lg:block">
            <div class="w-28 h-28 bg-white/10 backdrop-blur-sm rounded-3xl flex items-center justify-center">
                <i class="fas fa-book-open text-5xl text-white/40"></i>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="group glass-card rounded-2xl p-5 hover-lift cursor-default">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/25">
                <i class="fas fa-layer-group text-white text-base"></i>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="text-[10px] text-slate-400 hover:text-primary transition opacity-0 group-hover:opacity-100 font-semibold">
                Lihat <i class="fas fa-arrow-right text-[8px]"></i>
            </a>
        </div>
        <p class="text-3xl font-extrabold text-slate-800 tracking-tight">{{ $stats['total_categories'] }}</p>
        <p class="text-xs text-slate-400 mt-1 font-medium">Total Kategori</p>
    </div>

    <div class="group glass-card rounded-2xl p-5 hover-lift cursor-default">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/25">
                <i class="fas fa-book text-white text-base"></i>
            </div>
            <a href="{{ route('admin.books.index') }}" class="text-[10px] text-slate-400 hover:text-primary transition opacity-0 group-hover:opacity-100 font-semibold">
                Lihat <i class="fas fa-arrow-right text-[8px]"></i>
            </a>
        </div>
        <p class="text-3xl font-extrabold text-slate-800 tracking-tight">{{ $stats['total_books'] }}</p>
        <p class="text-xs text-slate-400 mt-1 font-medium">Total Buku</p>
    </div>

    <div class="group glass-card rounded-2xl p-5 hover-lift cursor-default">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-violet-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-violet-500/25">
                <i class="fas fa-users text-white text-base"></i>
            </div>
            <a href="{{ route('admin.users.index') }}" class="text-[10px] text-slate-400 hover:text-primary transition opacity-0 group-hover:opacity-100 font-semibold">
                Lihat <i class="fas fa-arrow-right text-[8px]"></i>
            </a>
        </div>
        <p class="text-3xl font-extrabold text-slate-800 tracking-tight">{{ $stats['total_users'] }}</p>
        <p class="text-xs text-slate-400 mt-1 font-medium">Total User</p>
    </div>

    <div class="group glass-card rounded-2xl p-5 hover-lift cursor-default">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-500/25">
                <i class="fas fa-shopping-bag text-white text-base"></i>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-[10px] text-slate-400 hover:text-primary transition opacity-0 group-hover:opacity-100 font-semibold">
                Lihat <i class="fas fa-arrow-right text-[8px]"></i>
            </a>
        </div>
        <p class="text-3xl font-extrabold text-slate-800 tracking-tight">{{ $stats['total_orders'] }}</p>
        <p class="text-xs text-slate-400 mt-1 font-medium">Total Pesanan</p>
    </div>
</div>

<!-- Revenue & Pending Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-8">
    <div class="lg:col-span-2 relative overflow-hidden bg-gradient-to-br from-emerald-500 via-emerald-600 to-teal-700 rounded-3xl p-7 text-white">
        <div class="absolute inset-0">
            <div class="absolute top-0 right-0 w-48 h-48 bg-white/10 rounded-full -translate-y-1/3 translate-x-1/4 blur-2xl"></div>
            <div class="absolute bottom-0 left-0 w-32 h-32 bg-teal-300/20 rounded-full translate-y-1/3 -translate-x-1/4 blur-xl"></div>
        </div>
        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm text-white/80 px-3 py-1.5 rounded-full text-[11px] font-semibold mb-4">
                <i class="fas fa-wallet"></i>
                <span>Total Pendapatan</span>
            </div>
            <p class="text-4xl font-extrabold tracking-tight mb-1">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
            <p class="text-sm text-emerald-100/70">Dari pesanan yang telah selesai</p>
        </div>
    </div>

    <div class="glass-card rounded-3xl p-7 flex flex-col justify-between hover-lift">
        <div>
            <div class="flex items-center gap-2.5 mb-3">
                <div class="w-3 h-3 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full animate-pulse shadow-lg shadow-amber-400/40"></div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Menunggu Proses</span>
            </div>
            <p class="text-4xl font-extrabold text-slate-800 tracking-tight">{{ $stats['pending_orders'] }}</p>
            <p class="text-xs text-slate-400 mt-1 font-medium">Pesanan perlu diproses</p>
        </div>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
           class="mt-5 inline-flex items-center gap-2 text-xs font-bold text-primary hover:text-primary-dark transition bg-primary/5 hover:bg-primary/10 px-4 py-2.5 rounded-xl w-fit">
            Proses Sekarang <i class="fas fa-arrow-right text-[9px]"></i>
        </a>
    </div>
</div>

<!-- Recent Orders -->
<div class="glass-card rounded-3xl overflow-hidden hover-lift">
    <div class="px-7 py-6 flex items-center justify-between border-b border-slate-100/80">
        <div>
            <h3 class="text-base font-extrabold text-slate-800">Pesanan Terbaru</h3>
            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">Daftar pesanan terakhir yang masuk</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-primary hover:text-primary-dark transition bg-primary/5 hover:bg-primary/10 px-4 py-2 rounded-xl">
            Lihat Semua <i class="fas fa-arrow-right text-[9px]"></i>
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. Order</th>
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Customer</th>
                    <th class="px-7 py-4 text-right text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total</th>
                    <th class="px-7 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</th>
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100/50">
                @forelse($recentOrders as $order)
                <tr class="hover:bg-primary/[0.02] transition-colors">
                    <td class="px-7 py-4">
                        <a href="{{ route('admin.orders.show', $order) }}" class="font-bold text-slate-800 hover:text-primary transition text-[13px]">{{ $order->order_number }}</a>
                    </td>
                    <td class="px-7 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-primary/10 to-purple-100 rounded-xl flex items-center justify-center text-primary text-[10px] font-extrabold">
                                {{ strtoupper(substr($order->user->name ?? '?', 0, 1)) }}
                            </div>
                            <span class="text-[13px] text-slate-600 font-medium">{{ $order->user->name ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="px-7 py-4 text-right font-bold text-slate-800 text-[13px]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="px-7 py-4 text-center">
                        @php
                            $statusStyles = [
                                'pending' => 'bg-amber-50 text-amber-600 border-amber-200/60 shadow-amber-100',
                                'processing' => 'bg-blue-50 text-blue-600 border-blue-200/60 shadow-blue-100',
                                'completed' => 'bg-emerald-50 text-emerald-600 border-emerald-200/60 shadow-emerald-100',
                                'cancelled' => 'bg-red-50 text-red-600 border-red-200/60 shadow-red-100',
                            ];
                            $statusLabels = ['pending' => 'Menunggu', 'processing' => 'Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold border shadow-sm {{ $statusStyles[$order->status] ?? '' }}">
                            {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-7 py-4 text-[13px] text-slate-400 font-medium">{{ $order->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-7 py-16 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-gradient-to-br from-slate-100 to-slate-50 rounded-3xl flex items-center justify-center mb-4 shadow-inner">
                                <i class="fas fa-shopping-bag text-slate-300 text-xl"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-400">Belum ada pesanan</p>
                            <p class="text-xs text-slate-300 mt-0.5">Pesanan baru akan tampil di sini</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
