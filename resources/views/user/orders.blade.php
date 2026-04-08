@extends('layouts.user')

@section('title', 'Pesanan Saya')

@section('content')
    @if($orders->isEmpty())
        <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
            <i class="fas fa-box-open text-4xl text-gray-200 mb-4"></i>
            <h3 class="text-base font-semibold text-gray-600 mb-1">Belum ada pesanan</h3>
            <p class="text-sm text-gray-400 mb-5">Mulai belanja dan buat pesanan pertama Anda</p>
            <a href="{{ route('shop.index') }}" class="btn-primary inline-flex items-center gap-2 text-white px-5 py-2.5 rounded-xl text-sm font-medium">
                <i class="fas fa-bag-shopping text-xs"></i> Mulai Belanja
            </a>
        </div>
    @else
        <!-- Stats -->
        <div class="grid grid-cols-4 gap-3 mb-6">
            <div class="bg-white rounded-xl border border-gray-100 px-4 py-3 flex items-center gap-3">
                <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-box text-blue-500 text-xs"></i>
                </div>
                <div>
                    <p class="text-lg font-bold text-gray-900 leading-none">{{ $orders->total() }}</p>
                    <p class="text-[10px] text-gray-400 mt-0.5">Total Pesanan</p>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 px-4 py-3 flex items-center gap-3">
                <div class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-amber-500 text-xs"></i>
                </div>
                <div>
                    <p class="text-lg font-bold text-gray-900 leading-none">{{ $orders->where('status', 'pending')->count() }}</p>
                    <p class="text-[10px] text-gray-400 mt-0.5">Menunggu</p>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 px-4 py-3 flex items-center gap-3">
                <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-spinner text-blue-500 text-xs"></i>
                </div>
                <div>
                    <p class="text-lg font-bold text-gray-900 leading-none">{{ $orders->where('status', 'processing')->count() }}</p>
                    <p class="text-[10px] text-gray-400 mt-0.5">Diproses</p>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 px-4 py-3 flex items-center gap-3">
                <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check text-emerald-500 text-xs"></i>
                </div>
                <div>
                    <p class="text-lg font-bold text-gray-900 leading-none">{{ $orders->where('status', 'completed')->count() }}</p>
                    <p class="text-[10px] text-gray-400 mt-0.5">Selesai</p>
                </div>
            </div>
        </div>

        <!-- Order List -->
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
            @foreach($orders as $order)
            @php
                $statusMap = [
                    'pending' => ['bg-amber-50 text-amber-600', 'fa-clock', 'Menunggu'],
                    'processing' => ['bg-blue-50 text-blue-600', 'fa-spinner', 'Diproses'],
                    'completed' => ['bg-emerald-50 text-emerald-600', 'fa-check-circle', 'Selesai'],
                    'cancelled' => ['bg-red-50 text-red-500', 'fa-times-circle', 'Dibatalkan'],
                ];
                [$sClass, $sIcon, $sLabel] = $statusMap[$order->status];
            @endphp
            <div class="px-6 py-4 border-b border-gray-50 last:border-0 hover:bg-gray-50/40 transition">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-[#f5f5f7] rounded-lg flex items-center justify-center">
                            <i class="fas fa-receipt text-gray-400 text-xs"></i>
                        </div>
                        <div>
                            <span class="text-sm font-semibold text-gray-900">{{ $order->order_number }}</span>
                            <span class="text-[11px] text-gray-400 ml-2">
                                <i class="far fa-calendar text-[9px]"></i> {{ $order->created_at->format('d M Y, H:i') }} · {{ $order->items->count() }} item
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center gap-1 {{ $sClass }} text-[10px] font-semibold px-2.5 py-1 rounded-lg">
                            <i class="fas {{ $sIcon }} text-[8px]"></i> {{ $sLabel }}
                        </span>
                        <a href="{{ route('user.orders.show', $order) }}" class="text-xs text-gray-400 hover:text-primary font-medium transition">
                            Detail <i class="fas fa-chevron-right text-[8px] ml-0.5"></i>
                        </a>
                    </div>
                </div>
                <div class="flex items-center justify-between pl-11">
                    <div class="flex items-center gap-2">
                        @foreach($order->items->take(4) as $item)
                        @php
                            $gradients = ['from-green-100 to-green-200','from-orange-100 to-red-100','from-yellow-100 to-amber-100','from-purple-100 to-indigo-100'];
                        @endphp
                        <div class="w-10 h-13 bg-gradient-to-br {{ $gradients[$item->book_id % count($gradients)] }} rounded-lg flex items-center justify-center overflow-hidden">
                            @if($item->book && $item->book->cover_image)
                                <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-book text-[10px] text-gray-500 opacity-30"></i>
                            @endif
                        </div>
                        @endforeach
                        @if($order->items->count() > 4)
                            <span class="text-[10px] text-gray-400 font-medium">+{{ $order->items->count() - 4 }}</span>
                        @endif
                    </div>
                    <p class="text-sm font-bold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links('pagination::tailwind') }}
        </div>
    @endif
@endsection
