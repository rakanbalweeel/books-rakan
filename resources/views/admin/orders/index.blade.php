@extends('layouts.admin')
@section('title', 'Pesanan')
@section('subtitle', 'Kelola semua pesanan pelanggan')

@section('content')
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-500/20">
            <i class="fas fa-shopping-bag text-white text-sm"></i>
        </div>
        <div>
            <span class="text-xs font-bold text-slate-500">Total</span>
            <p class="text-lg font-extrabold text-slate-800">{{ $orders->total() }} Pesanan</p>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="glass-card rounded-2xl p-5 mb-6">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. order, nama, atau email..."
                   class="w-full pl-11 pr-4 py-3 border border-slate-200/60 rounded-xl text-sm focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition bg-white/50">
        </div>
        <select name="status" class="px-4 py-3 border border-slate-200/60 rounded-xl text-sm focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition bg-white/50">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Diproses</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
        </select>
        <button type="submit" class="bg-slate-800 text-white px-6 py-3 rounded-xl text-sm font-bold hover:bg-slate-700 transition flex items-center gap-2">
            <i class="fas fa-search text-[10px]"></i> Filter
        </button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.orders.index') }}" class="px-5 py-3 rounded-xl text-sm font-bold text-slate-500 hover:bg-white transition text-center border border-slate-200/60">Reset</a>
        @endif
    </form>
</div>

<div class="glass-card rounded-3xl overflow-hidden hover-lift">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gradient-to-r from-slate-50/80 to-indigo-50/30">
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">#</th>
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. Order</th>
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Customer</th>
                    <th class="px-7 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Items</th>
                    <th class="px-7 py-4 text-right text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total</th>
                    <th class="px-7 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</th>
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                    <th class="px-7 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100/50">
                @forelse($orders as $index => $order)
                @php
                    $statusStyles = [
                        'pending' => 'bg-amber-50 text-amber-600 border-amber-200/60 shadow-amber-100',
                        'processing' => 'bg-blue-50 text-blue-600 border-blue-200/60 shadow-blue-100',
                        'completed' => 'bg-emerald-50 text-emerald-600 border-emerald-200/60 shadow-emerald-100',
                        'cancelled' => 'bg-red-50 text-red-600 border-red-200/60 shadow-red-100',
                    ];
                    $statusLabels = ['pending' => 'Menunggu', 'processing' => 'Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
                @endphp
                <tr class="hover:bg-primary/[0.02] transition-colors">
                    <td class="px-7 py-4 text-xs text-slate-400 font-bold">{{ $orders->firstItem() + $index }}</td>
                    <td class="px-7 py-4">
                        <a href="{{ route('admin.orders.show', $order) }}" class="font-bold text-slate-800 hover:text-primary transition text-[13px]">{{ $order->order_number }}</a>
                    </td>
                    <td class="px-7 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-gradient-to-br from-primary/10 to-purple-100 rounded-xl flex items-center justify-center text-primary text-[10px] font-extrabold border border-primary/10">
                                {{ strtoupper(substr($order->user->name ?? '?', 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-[13px]">{{ $order->user->name ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $order->user->email ?? '' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-7 py-4 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-slate-50 text-slate-600 text-[13px] font-bold border border-slate-100">{{ $order->items->sum('quantity') }}</span>
                    </td>
                    <td class="px-7 py-4 text-right font-bold text-slate-800 text-[13px]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="px-7 py-4 text-center">
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-bold border shadow-sm {{ $statusStyles[$order->status] ?? '' }}">
                            {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-7 py-4 text-[13px] text-slate-400 font-medium">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="px-7 py-4 text-center">
                        <a href="{{ route('admin.orders.show', $order) }}"
                           class="w-9 h-9 rounded-xl inline-flex items-center justify-center text-slate-400 hover:text-primary hover:bg-primary/5 transition-all hover:shadow-sm" title="Detail">
                            <i class="fas fa-eye text-xs"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-7 py-20 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-slate-100 to-indigo-50 rounded-3xl flex items-center justify-center mb-4 shadow-inner">
                                <i class="fas fa-shopping-bag text-slate-300 text-2xl"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-400">Belum ada pesanan</p>
                            <p class="text-xs text-slate-300 mt-1">Pesanan baru akan muncul di sini</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
    <div class="px-7 py-5 border-t border-slate-100/60">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
