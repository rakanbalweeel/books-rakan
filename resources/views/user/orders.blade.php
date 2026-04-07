@extends('layouts.user')

@section('title', 'Pesanan Saya')

@section('content')

        @if($orders->isEmpty())
            <div class="text-center py-20">
                <i class="fas fa-box text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-600">Belum ada pesanan</h3>
                <p class="text-sm text-gray-400 mt-1">Mulai belanja dan buat pesanan pertama Anda</p>
                <a href="{{ route('shop.index') }}" class="btn-primary inline-block text-white px-6 py-2.5 rounded-lg text-sm mt-6">
                    <i class="fas fa-shopping-bag mr-2"></i> Mulai Belanja
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($orders as $order)
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden hover:shadow-md transition">
                    <!-- Order Header -->
                    <div class="px-6 py-4 bg-gray-50 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex items-center gap-4">
                            <div>
                                <span class="text-sm font-semibold text-gray-900">{{ $order->order_number }}</span>
                                <span class="text-xs text-gray-400 ml-2">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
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
                            <span class="inline-block {{ $statusColors[$order->status] }} text-xs font-semibold px-3 py-1 rounded-full">
                                {{ $statusLabels[$order->status] }}
                            </span>
                            <a href="{{ route('user.orders.show', $order) }}" class="text-sm text-primary hover:underline font-medium">
                                Detail <i class="fas fa-chevron-right text-xs ml-1"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Order Items Preview -->
                    <div class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            @foreach($order->items->take(3) as $item)
                            @php
                                $gradients = ['from-green-100 to-green-200','from-orange-100 to-red-100','from-yellow-100 to-amber-100','from-purple-100 to-indigo-100'];
                                $icons = ['fa-book','fa-book-open','fa-feather-pointed','fa-wand-magic-sparkles'];
                            @endphp
                            <div class="w-12 h-14 bg-gradient-to-br {{ $gradients[$item->book_id % count($gradients)] }} rounded flex items-center justify-center shrink-0 overflow-hidden">
                                @if($item->book && $item->book->cover_image)
                                    <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fas {{ $icons[$item->book_id % count($icons)] }} text-sm text-gray-500 opacity-50"></i>
                                @endif
                            </div>
                            @endforeach
                            @if($order->items->count() > 3)
                                <span class="text-xs text-gray-400">+{{ $order->items->count() - 3 }} lainnya</span>
                            @endif
                            <div class="ml-auto text-right">
                                <p class="text-xs text-gray-500">Total</p>
                                <p class="text-lg font-bold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $orders->links('pagination::tailwind') }}
            </div>
        @endif
@endsection
