@extends('layouts.admin')
@section('title', 'Detail Pesanan')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-500 hover:text-primary transition">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke daftar pesanan
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Details -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Order Info Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-900 text-lg">{{ $order->order_number }}</h3>
                @php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-700',
                        'processing' => 'bg-blue-100 text-blue-700',
                        'completed' => 'bg-green-100 text-green-700',
                        'cancelled' => 'bg-red-100 text-red-700',
                    ];
                @endphp
                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$order->status] ?? '' }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Tanggal Order</p>
                    <p class="font-medium text-gray-900">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Total</p>
                    <p class="font-bold text-lg text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            </div>
            @if($order->shipping_address)
            <div class="mt-4 text-sm">
                <p class="text-gray-500">Alamat Pengiriman</p>
                <p class="text-gray-900">{{ $order->shipping_address }}</p>
            </div>
            @endif
            @if($order->notes)
            <div class="mt-4 text-sm">
                <p class="text-gray-500">Catatan</p>
                <p class="text-gray-900">{{ $order->notes }}</p>
            </div>
            @endif
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-5 border-b border-gray-100">
                <h3 class="font-semibold text-gray-900">Item Pesanan ({{ $order->items->count() }})</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Buku</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Harga</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Qty</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($order->items as $item)
                        <tr>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if($item->book && $item->book->cover_image)
                                        <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="w-10 h-14 object-cover rounded">
                                    @else
                                        <div class="w-10 h-14 bg-gray-100 rounded flex items-center justify-center">
                                            <i class="fas fa-book text-gray-400 text-sm"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $item->book->title ?? 'Buku dihapus' }}</p>
                                        <p class="text-xs text-gray-400">{{ $item->book->author ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-right text-gray-600">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-center text-gray-600">{{ $item->quantity }}</td>
                            <td class="px-5 py-3 text-right font-medium text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="px-5 py-3 text-right font-semibold text-gray-700">Grand Total</td>
                            <td class="px-5 py-3 text-right font-bold text-gray-900 text-lg">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Customer Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Info Customer</h3>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center text-primary font-bold">
                    {{ strtoupper(substr($order->user->name ?? '?', 0, 1)) }}
                </div>
                <div>
                    <p class="font-medium text-gray-900">{{ $order->user->name ?? '-' }}</p>
                    <p class="text-xs text-gray-400">{{ $order->user->email ?? '' }}</p>
                </div>
            </div>
        </div>

        <!-- Update Status -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Update Status</h3>
            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                @csrf
                @method('PATCH')
                <select name="status"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-transparent outline-none mb-3">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button type="submit"
                        class="w-full bg-primary hover:bg-primary-dark text-white py-2.5 rounded-lg text-sm font-medium transition">
                    <i class="fas fa-save mr-1"></i> Update Status
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
