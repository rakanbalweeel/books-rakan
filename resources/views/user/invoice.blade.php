<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $order->order_number }} - WellBooks</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 'sans': ['Inter', 'sans-serif'] },
                    colors: { 'primary': '#E23E32', 'primary-dark': '#C62828' }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .invoice-card { box-shadow: none !important; border: none !important; }
        }
    </style>
</head>
<body class="bg-[#f5f5f7] min-h-screen">

    <!-- Top Action Bar -->
    <div class="no-print bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-3xl mx-auto px-6 py-3 flex items-center justify-between">
            <a href="{{ route('user.orders.show', $order) }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-primary transition">
                <i class="fas fa-arrow-left text-[10px]"></i> Kembali
            </a>
            <div class="flex items-center gap-2">
                <button onclick="window.print()" class="inline-flex items-center gap-2 bg-gray-900 hover:bg-gray-800 text-white px-4 py-2 rounded-xl text-sm font-medium transition">
                    <i class="fas fa-print text-xs"></i> Cetak
                </button>
                <a href="{{ route('user.orders') }}" class="inline-flex items-center gap-2 border border-gray-200 text-gray-600 hover:bg-gray-50 px-4 py-2 rounded-xl text-sm font-medium transition">
                    Pesanan Saya
                </a>
            </div>
        </div>
    </div>

    <!-- Invoice -->
    <div class="max-w-3xl mx-auto px-6 py-10">
        <div class="invoice-card bg-white rounded-2xl border border-gray-100 overflow-hidden">

            <!-- Header -->
            <div class="px-8 pt-8 pb-6 border-b border-gray-100">
                <div class="flex items-start justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">INVOICE</h1>
                        <p class="text-sm text-gray-400 mt-1">{{ $order->order_number }}</p>
                    </div>
                    <div class="text-right">
                        <h2 class="text-lg font-bold text-primary">WellBooks</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Library & Bookstore</p>
                    </div>
                </div>
            </div>

            <!-- Info Grid -->
            <div class="px-8 py-6 grid grid-cols-2 gap-6 border-b border-gray-50">
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-2">Ditagihkan Kepada</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $order->user->name }}</p>
                    <p class="text-sm text-gray-500 mt-0.5">{{ $order->user->email }}</p>
                    @if($order->phone)
                        <p class="text-sm text-gray-500 mt-0.5">{{ $order->phone }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-2">Detail Invoice</p>
                    <div class="space-y-1 text-sm">
                        <div class="flex justify-end gap-3">
                            <span class="text-gray-400">Tanggal</span>
                            <span class="text-gray-900 font-medium w-32 text-right">{{ $order->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-end gap-3">
                            <span class="text-gray-400">Waktu</span>
                            <span class="text-gray-900 font-medium w-32 text-right">{{ $order->created_at->format('H:i') }} WIB</span>
                        </div>
                        <div class="flex justify-end gap-3">
                            <span class="text-gray-400">Pembayaran</span>
                            <span class="text-gray-900 font-medium w-32 text-right">COD</span>
                        </div>
                        <div class="flex justify-end gap-3">
                            <span class="text-gray-400">Status</span>
                            @php
                                $statusMap = [
                                    'pending' => ['bg-amber-50 text-amber-600', 'Menunggu'],
                                    'processing' => ['bg-blue-50 text-blue-600', 'Diproses'],
                                    'completed' => ['bg-emerald-50 text-emerald-600', 'Selesai'],
                                    'cancelled' => ['bg-red-50 text-red-500', 'Dibatalkan'],
                                ];
                                [$sClass, $sLabel] = $statusMap[$order->status];
                            @endphp
                            <span class="w-32 text-right">
                                <span class="inline-flex {{ $sClass }} text-[10px] font-semibold px-2 py-0.5 rounded-md">{{ $sLabel }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alamat Pengiriman -->
            <div class="px-8 py-5 border-b border-gray-50">
                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Alamat Pengiriman</p>
                <p class="text-sm text-gray-700">{{ $order->shipping_address }}</p>
                @if($order->notes)
                    <p class="text-xs text-gray-400 mt-1"><i class="fas fa-sticky-note text-[9px] mr-1"></i> {{ $order->notes }}</p>
                @endif
            </div>

            <!-- Item Table -->
            <div class="px-8 py-6">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="text-left text-[10px] font-semibold text-gray-400 uppercase tracking-wider pb-3 w-8">No</th>
                            <th class="text-left text-[10px] font-semibold text-gray-400 uppercase tracking-wider pb-3">Buku</th>
                            <th class="text-center text-[10px] font-semibold text-gray-400 uppercase tracking-wider pb-3 w-16">Qty</th>
                            <th class="text-right text-[10px] font-semibold text-gray-400 uppercase tracking-wider pb-3 w-28">Harga</th>
                            <th class="text-right text-[10px] font-semibold text-gray-400 uppercase tracking-wider pb-3 w-32">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $index => $item)
                        <tr class="border-b border-gray-50 last:border-0">
                            <td class="py-3 text-sm text-gray-400">{{ $index + 1 }}</td>
                            <td class="py-3">
                                <p class="text-sm font-medium text-gray-900">{{ $item->book->title ?? 'Buku dihapus' }}</p>
                                <p class="text-xs text-gray-400">{{ $item->book->author ?? '-' }}</p>
                            </td>
                            <td class="py-3 text-sm text-gray-600 text-center">{{ $item->quantity }}</td>
                            <td class="py-3 text-sm text-gray-600 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="py-3 text-sm font-semibold text-gray-900 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Totals -->
            <div class="px-8 py-6 bg-[#f9f9fb] border-t border-gray-100">
                <div class="flex justify-end">
                    <div class="w-64 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Subtotal</span>
                            <span class="text-gray-900 font-medium">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Ongkos Kirim</span>
                            <span class="text-emerald-600 font-medium">Gratis</span>
                        </div>
                        <div class="flex justify-between pt-3 mt-2 border-t border-gray-200">
                            <span class="font-bold text-gray-900">Total</span>
                            <span class="text-xl font-bold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-8 py-5 border-t border-gray-100 text-center">
                <p class="text-xs text-gray-400">Terima kasih telah berbelanja di <span class="font-semibold text-gray-600">WellBooks Library</span></p>
                <p class="text-[10px] text-gray-300 mt-1">Invoice ini sah sebagai bukti transaksi</p>
            </div>

        </div>

        <!-- Print Footer Info -->
        <div class="no-print text-center mt-6">
            <p class="text-xs text-gray-400">
                <i class="fas fa-info-circle text-[9px] mr-1"></i> Gunakan tombol "Cetak" di atas atau tekan <kbd class="bg-gray-100 border border-gray-200 px-1.5 py-0.5 rounded text-[10px] font-mono">Ctrl+P</kbd> untuk mencetak invoice
            </p>
        </div>
    </div>

</body>
</html>
