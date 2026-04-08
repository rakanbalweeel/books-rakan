@extends('layouts.admin')
@section('title', 'Pesanan')
@section('subtitle', 'Kelola semua pesanan pelanggan')

@section('content')
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
    <div class="flex items-center gap-3">
        <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-3 py-1 rounded-lg">{{ $orders->total() }} pesanan</span>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-2xl border border-slate-100 p-4 mb-5">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. order, nama, atau email..."
                   class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition">
        </div>
        <select name="status" class="px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition bg-white">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Diproses</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
        </select>
        <button type="submit" class="bg-slate-900 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-800 transition flex items-center gap-2">
            <i class="fas fa-search text-[10px]"></i> Filter
        </button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.orders.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium text-slate-500 hover:bg-slate-50 transition text-center border border-slate-200">Reset</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">#</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. Order</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Customer</th>
                    <th class="px-6 py-3.5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Items</th>
                    <th class="px-6 py-3.5 text-right text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-3.5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3.5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($orders as $index => $order)
                @php
                    $statusStyles = [
                        'pending' => 'bg-amber-50 text-amber-600 border-amber-200',
                        'processing' => 'bg-blue-50 text-blue-600 border-blue-200',
                        'completed' => 'bg-emerald-50 text-emerald-600 border-emerald-200',
                        'cancelled' => 'bg-red-50 text-red-600 border-red-200',
                    ];
                    $statusLabels = ['pending' => 'Menunggu', 'processing' => 'Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
                @endphp
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-6 py-4 text-xs text-slate-400">{{ $orders->firstItem() + $index }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-slate-900 hover:text-primary transition text-[13px]">{{ $order->order_number }}</a>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 bg-gradient-to-br from-slate-100 to-slate-50 rounded-lg flex items-center justify-center text-slate-500 text-[10px] font-bold border border-slate-100">
                                {{ strtoupper(substr($order->user->name ?? '?', 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-slate-900 text-[13px]">{{ $order->user->name ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $order->user->email ?? '' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="text-[13px] text-slate-600 font-medium">{{ $order->items->count() }}</span>
                    </td>
                    <td class="px-6 py-4 text-right font-semibold text-slate-900 text-[13px]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold border {{ $statusStyles[$order->status] ?? '' }}">
                            {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-[13px] text-slate-400">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('admin.orders.show', $order) }}"
                           class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition" title="Detail">
                            <i class="fas fa-eye text-xs"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-14 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center mb-3">
                                <i class="fas fa-shopping-cart text-slate-300 text-xl"></i>
                            </div>
                            <p class="text-sm font-medium text-slate-400">Belum ada pesanan</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
