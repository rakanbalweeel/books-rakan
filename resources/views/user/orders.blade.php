@extends('layouts.user')

@section('title', 'Pesanan Saya')

@section('content')
    @if($orders->isEmpty())
        <div class="text-center py-16 glass-card rounded-3xl">
            <div class="w-16 h-16 bg-gradient-to-br from-slate-50 to-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-box-open text-2xl text-slate-300"></i>
            </div>
            <h3 class="text-base font-bold text-slate-700 mb-1">Belum ada pesanan</h3>
            <p class="text-sm text-slate-400 mb-5 font-medium">Mulai belanja dan buat pesanan pertama Anda</p>
            <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 text-white px-5 py-2.5 rounded-xl text-sm font-bold bg-gradient-to-r from-primary to-purple-600 hover:shadow-lg hover:shadow-primary/25 transition-all">
                <i class="fas fa-bag-shopping text-xs"></i> Mulai Belanja
            </a>
        </div>
    @else
        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
            <div class="glass-card rounded-2xl px-4 py-3.5 flex items-center gap-3 hover-lift">
                <div class="w-9 h-9 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                    <i class="fas fa-box text-white text-xs"></i>
                </div>
                <div>
                    <p class="text-lg font-extrabold text-slate-800 leading-none">{{ $orders->total() }}</p>
                    <p class="text-[10px] text-slate-400 mt-0.5 font-bold">Total Pesanan</p>
                </div>
            </div>
            <div class="glass-card rounded-2xl px-4 py-3.5 flex items-center gap-3 hover-lift">
                <div class="w-9 h-9 bg-gradient-to-br from-amber-400 to-orange-500 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/20">
                    <i class="fas fa-clock text-white text-xs"></i>
                </div>
                <div>
                    <p class="text-lg font-extrabold text-slate-800 leading-none">{{ $orders->where('status', 'pending')->count() }}</p>
                    <p class="text-[10px] text-slate-400 mt-0.5 font-bold">Menunggu</p>
                </div>
            </div>
            <div class="glass-card rounded-2xl px-4 py-3.5 flex items-center gap-3 hover-lift">
                <div class="w-9 h-9 bg-gradient-to-br from-blue-400 to-indigo-500 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                    <i class="fas fa-spinner text-white text-xs"></i>
                </div>
                <div>
                    <p class="text-lg font-extrabold text-slate-800 leading-none">{{ $orders->where('status', 'processing')->count() }}</p>
                    <p class="text-[10px] text-slate-400 mt-0.5 font-bold">Diproses</p>
                </div>
            </div>
            <div class="glass-card rounded-2xl px-4 py-3.5 flex items-center gap-3 hover-lift">
                <div class="w-9 h-9 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/20">
                    <i class="fas fa-check text-white text-xs"></i>
                </div>
                <div>
                    <p class="text-lg font-extrabold text-slate-800 leading-none">{{ $orders->where('status', 'completed')->count() }}</p>
                    <p class="text-[10px] text-slate-400 mt-0.5 font-bold">Selesai</p>
                </div>
            </div>
        </div>

        <!-- Order List -->
        <div class="glass-card rounded-3xl overflow-hidden">
            @foreach($orders as $order)
            @php
                $statusMap = [
                    'pending' => ['bg-amber-50/80 text-amber-600 border border-amber-200/50', 'fa-clock', 'Menunggu'],
                    'processing' => ['bg-blue-50/80 text-blue-600 border border-blue-200/50', 'fa-spinner', 'Diproses'],
                    'completed' => ['bg-emerald-50/80 text-emerald-600 border border-emerald-200/50', 'fa-check-circle', 'Selesai'],
                    'cancelled' => ['bg-red-50/80 text-red-500 border border-red-200/50', 'fa-times-circle', 'Dibatalkan'],
                ];
                [$sClass, $sIcon, $sLabel] = $statusMap[$order->status];
            @endphp
            <div class="px-6 py-4 border-b border-slate-100/60 last:border-0 hover:bg-white/40 transition">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-gradient-to-br from-slate-50 to-slate-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-receipt text-slate-400 text-xs"></i>
                        </div>
                        <div>
                            <span class="text-sm font-bold text-slate-800">{{ $order->order_number }}</span>
                            <span class="text-[11px] text-slate-400 ml-2 font-medium">
                                <i class="far fa-calendar text-[9px]"></i> {{ $order->created_at->format('d M Y, H:i') }} · {{ $order->items->count() }} item
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center gap-1 {{ $sClass }} text-[10px] font-bold px-2.5 py-1 rounded-lg">
                            <i class="fas {{ $sIcon }} text-[8px]"></i> {{ $sLabel }}
                        </span>
                        <a href="{{ route('user.orders.show', $order) }}" class="text-xs text-slate-400 hover:text-primary font-bold transition">
                            Detail <i class="fas fa-chevron-right text-[8px] ml-0.5"></i>
                        </a>
                    </div>
                </div>
                <div class="flex items-center justify-between pl-12">
                    <div class="flex items-center gap-2">
                        @foreach($order->items->take(4) as $item)
                        @php
                            $gradients = ['from-indigo-100 to-purple-100','from-emerald-100 to-teal-100','from-amber-100 to-orange-100','from-violet-100 to-pink-100'];
                        @endphp
                        <div class="w-10 h-13 bg-gradient-to-br {{ $gradients[$item->book_id % count($gradients)] }} rounded-xl flex items-center justify-center overflow-hidden shadow-sm">
                            @if($item->book && $item->book->cover_image)
                                <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-book text-[10px] text-slate-500 opacity-30"></i>
                            @endif
                        </div>
                        @endforeach
                        @if($order->items->count() > 4)
                            <span class="text-[10px] text-slate-400 font-bold">+{{ $order->items->count() - 4 }}</span>
                        @endif
                    </div>
                    <p class="text-sm font-extrabold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links('pagination::tailwind') }}
        </div>
    @endif
@endsection
