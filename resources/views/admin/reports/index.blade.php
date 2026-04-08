@extends('layouts.admin')

@section('title', 'Laporan')
@section('subtitle', 'Ringkasan data penjualan & performa toko')

@push('styles')
<style>
    .stat-card { transition: all 0.25s cubic-bezier(.4,0,.2,1); }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(0,0,0,0.06); }
    @media print {
        aside, header, .no-print { display: none !important; }
        main { margin-left: 0 !important; }
        .print-break { page-break-before: always; }
    }
</style>
@endpush

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-400">
            <i class="fas fa-calendar text-[10px]"></i>
            Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
        </span>
    </div>
    <div class="flex items-center gap-2 no-print">
        <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-[13px] font-medium text-slate-600 hover:bg-slate-50 hover:border-slate-300 transition">
            <i class="fas fa-print text-xs text-slate-400"></i> Cetak
        </button>
    </div>
</div>

<!-- Period Filter -->
<div class="bg-white border border-slate-100 rounded-2xl p-5 mb-6 no-print">
    <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Periode</label>
            <select name="period" onchange="toggleCustomDate(this.value)" class="px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-700 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 bg-slate-50/50">
                <option value="today" {{ $period == 'today' ? 'selected' : '' }}>Hari Ini</option>
                <option value="week" {{ $period == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                <option value="month" {{ $period == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                <option value="year" {{ $period == 'year' ? 'selected' : '' }}>Tahun Ini</option>
                <option value="all" {{ $period == 'all' ? 'selected' : '' }}>Semua Waktu</option>
                <option value="custom" {{ request('start_date') ? 'selected' : '' }}>Kustom</option>
            </select>
        </div>
        <div id="customDateFields" class="{{ request('start_date') ? '' : 'hidden' }} flex items-end gap-2">
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Dari</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 bg-slate-50/50">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Sampai</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 bg-slate-50/50">
            </div>
        </div>
        <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary-dark text-white rounded-xl text-sm font-semibold transition shadow-sm shadow-primary/20">
            <i class="fas fa-filter text-xs mr-1"></i> Filter
        </button>
    </form>
</div>

<!-- Summary Stats -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="stat-card bg-white rounded-2xl border border-slate-100 p-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-emerald-50 to-transparent rounded-bl-[40px]"></div>
        <div class="relative">
            <div class="w-10 h-10 bg-gradient-to-br from-emerald-100 to-emerald-50 rounded-xl flex items-center justify-center mb-3">
                <i class="fas fa-wallet text-emerald-500 text-sm"></i>
            </div>
            <p class="text-lg font-extrabold text-slate-900">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">Pendapatan</p>
        </div>
    </div>

    <div class="stat-card bg-white rounded-2xl border border-slate-100 p-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-blue-50 to-transparent rounded-bl-[40px]"></div>
        <div class="relative">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-100 to-blue-50 rounded-xl flex items-center justify-center mb-3">
                <i class="fas fa-shopping-cart text-blue-500 text-sm"></i>
            </div>
            <p class="text-lg font-extrabold text-slate-900">{{ $totalOrders }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">Total Pesanan</p>
        </div>
    </div>

    <div class="stat-card bg-white rounded-2xl border border-slate-100 p-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-green-50 to-transparent rounded-bl-[40px]"></div>
        <div class="relative">
            <div class="w-10 h-10 bg-gradient-to-br from-green-100 to-green-50 rounded-xl flex items-center justify-center mb-3">
                <i class="fas fa-check-circle text-green-500 text-sm"></i>
            </div>
            <p class="text-lg font-extrabold text-slate-900">{{ $completedOrders }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">Selesai</p>
        </div>
    </div>

    <div class="stat-card bg-white rounded-2xl border border-slate-100 p-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-red-50 to-transparent rounded-bl-[40px]"></div>
        <div class="relative">
            <div class="w-10 h-10 bg-gradient-to-br from-red-100 to-red-50 rounded-xl flex items-center justify-center mb-3">
                <i class="fas fa-times-circle text-red-500 text-sm"></i>
            </div>
            <p class="text-lg font-extrabold text-slate-900">{{ $cancelledOrders }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">Dibatalkan</p>
        </div>
    </div>

    <div class="stat-card bg-white rounded-2xl border border-slate-100 p-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-violet-50 to-transparent rounded-bl-[40px]"></div>
        <div class="relative">
            <div class="w-10 h-10 bg-gradient-to-br from-violet-100 to-violet-50 rounded-xl flex items-center justify-center mb-3">
                <i class="fas fa-user-plus text-violet-500 text-sm"></i>
            </div>
            <p class="text-lg font-extrabold text-slate-900">{{ $newUsers }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">User Baru</p>
        </div>
    </div>
</div>

<!-- Order Status Breakdown -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900">Status Pesanan</h3>
        </div>
        <div class="px-6 py-5">
            @php
                $statusConfig = [
                    'pending' => ['label' => 'Menunggu', 'color' => 'amber', 'icon' => 'fa-clock'],
                    'processing' => ['label' => 'Diproses', 'color' => 'blue', 'icon' => 'fa-spinner'],
                    'completed' => ['label' => 'Selesai', 'color' => 'emerald', 'icon' => 'fa-check'],
                    'cancelled' => ['label' => 'Dibatalkan', 'color' => 'red', 'icon' => 'fa-times'],
                ];
            @endphp
            <div class="space-y-4">
                @foreach($statusConfig as $key => $cfg)
                    @php
                        $data = $ordersByStatus[$key] ?? null;
                        $count = $data ? $data->total : 0;
                        $amount = $data ? $data->amount : 0;
                        $pct = $totalOrders > 0 ? round(($count / $totalOrders) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 bg-{{ $cfg['color'] }}-50 rounded-lg flex items-center justify-center">
                                    <i class="fas {{ $cfg['icon'] }} text-{{ $cfg['color'] }}-500 text-[10px]"></i>
                                </div>
                                <span class="text-[13px] text-slate-700 font-medium">{{ $cfg['label'] }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[13px] font-bold text-slate-900">{{ $count }}</span>
                                <span class="text-[10px] text-slate-400 ml-1">({{ $pct }}%)</span>
                            </div>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-1.5">
                            <div class="bg-{{ $cfg['color'] }}-500 h-1.5 rounded-full transition-all" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Revenue by Category -->
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900">Pendapatan per Kategori</h3>
        </div>
        <div class="px-6 py-5">
            @if($revenueByCategory->isEmpty())
                <p class="text-sm text-slate-400 text-center py-6">Belum ada data</p>
            @else
                @php $maxRevenue = $revenueByCategory->max('total_revenue'); @endphp
                <div class="space-y-4">
                    @foreach($revenueByCategory as $cat)
                        @php $catPct = $maxRevenue > 0 ? round(($cat->total_revenue / $maxRevenue) * 100) : 0; @endphp
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[13px] text-slate-700 font-medium">{{ $cat->name }}</span>
                                <div class="text-right">
                                    <span class="text-[12px] font-bold text-slate-900">Rp {{ number_format($cat->total_revenue, 0, ',', '.') }}</span>
                                    <span class="text-[10px] text-slate-400 ml-1">({{ $cat->total_sold }} terjual)</span>
                                </div>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5">
                                <div class="bg-primary h-1.5 rounded-full" style="width: {{ $catPct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Revenue Chart -->
@if($dailyRevenue->isNotEmpty())
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden mb-6">
    <div class="px-6 py-5 border-b border-slate-100">
        <h3 class="text-sm font-bold text-slate-900">Grafik Pendapatan Harian</h3>
    </div>
    <div class="px-6 py-5">
        @php $maxDaily = $dailyRevenue->max('total'); @endphp
        <div class="flex items-end gap-1 h-40 overflow-x-auto">
            @foreach($dailyRevenue as $day)
                @php
                    $barH = $maxDaily > 0 ? max(4, round(($day->total / $maxDaily) * 140)) : 4;
                @endphp
                <div class="flex flex-col items-center flex-1 min-w-[28px] group relative">
                    <div class="absolute bottom-full mb-1 hidden group-hover:block bg-slate-800 text-white text-[10px] px-2 py-1 rounded-lg whitespace-nowrap z-10 shadow-lg">
                        Rp {{ number_format($day->total, 0, ',', '.') }}<br>{{ $day->orders }} pesanan
                    </div>
                    <div class="w-full max-w-[24px] bg-primary/70 hover:bg-primary rounded-t-md transition cursor-pointer" style="height: {{ $barH }}px"></div>
                    <span class="text-[8px] text-slate-400 mt-1 whitespace-nowrap">{{ \Carbon\Carbon::parse($day->date)->format('d/m') }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Tables Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
    <!-- Top Selling Books -->
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900">Buku Terlaris</h3>
        </div>
        @if($topBooks->isEmpty())
            <p class="text-sm text-slate-400 text-center py-8">Belum ada data penjualan</p>
        @else
            <div class="divide-y divide-slate-50">
                @foreach($topBooks as $i => $book)
                <div class="px-6 py-3.5 flex items-center gap-3 hover:bg-slate-50/50 transition">
                    <span class="text-xs font-extrabold {{ $i < 3 ? 'text-primary' : 'text-slate-300' }} w-5 text-center">#{{ $i + 1 }}</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-semibold text-slate-900 truncate">{{ $book->title }}</p>
                        <p class="text-[11px] text-slate-400">{{ $book->author }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-[13px] font-bold text-slate-900">{{ $book->total_sold }} terjual</p>
                        <p class="text-[10px] text-slate-400">Rp {{ number_format($book->total_revenue, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Top Customers -->
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900">Pelanggan Teratas</h3>
        </div>
        @if($topCustomers->isEmpty())
            <p class="text-sm text-slate-400 text-center py-8">Belum ada data</p>
        @else
            <div class="divide-y divide-slate-50">
                @foreach($topCustomers as $i => $customer)
                <div class="px-6 py-3.5 flex items-center gap-3 hover:bg-slate-50/50 transition">
                    <div class="w-9 h-9 bg-gradient-to-br from-primary/10 to-primary/5 rounded-xl flex items-center justify-center text-primary text-xs font-bold shrink-0 border border-primary/10">
                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-semibold text-slate-900 truncate">{{ $customer->name }}</p>
                        <p class="text-[11px] text-slate-400">{{ $customer->email }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-[13px] font-bold text-slate-900">Rp {{ number_format($customer->total_spent, 0, ',', '.') }}</p>
                        <p class="text-[10px] text-slate-400">{{ $customer->total_orders }} pesanan</p>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- Low Stock Alert -->
@if($lowStockBooks->isNotEmpty())
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden mb-6">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-2.5">
        <div class="w-7 h-7 bg-amber-50 rounded-lg flex items-center justify-center">
            <i class="fas fa-exclamation-triangle text-amber-500 text-[10px]"></i>
        </div>
        <h3 class="text-sm font-bold text-slate-900">Peringatan Stok Rendah</h3>
        <span class="text-[10px] text-slate-400 font-medium">(≤ 10 item)</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Buku</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Penulis</th>
                    <th class="px-6 py-3.5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sisa Stok</th>
                    <th class="px-6 py-3.5 text-right text-[10px] font-bold text-slate-400 uppercase tracking-wider">Harga</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($lowStockBooks as $book)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-6 py-3.5 font-semibold text-slate-900 text-[13px]">{{ $book->title }}</td>
                    <td class="px-6 py-3.5 text-slate-500 text-[13px]">{{ $book->author }}</td>
                    <td class="px-6 py-3.5 text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold border {{ $book->stock <= 3 ? 'bg-red-50 text-red-600 border-red-100' : 'bg-amber-50 text-amber-600 border-amber-100' }}">
                            {{ $book->stock }}
                        </span>
                    </td>
                    <td class="px-6 py-3.5 text-right text-slate-900 text-[13px] font-medium">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    function toggleCustomDate(val) {
        document.getElementById('customDateFields').classList.toggle('hidden', val !== 'custom');
    }
</script>
@endpush
