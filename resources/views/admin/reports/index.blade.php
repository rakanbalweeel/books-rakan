@extends('layouts.admin')

@section('title', 'Laporan')
@section('subtitle', 'Ringkasan data penjualan & performa toko')

@push('styles')
<style>
    .stat-card { transition: all 0.3s cubic-bezier(.4,0,.2,1); }
    .stat-card:hover { transform: translateY(-4px); }
    @media print {
        aside, header, .no-print { display: none !important; }
        main { margin-left: 0 !important; }
        .print-break { page-break-before: always; }
    }
</style>
@endpush

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 bg-gradient-to-br from-primary to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-primary/20">
            <i class="fas fa-chart-line text-white text-sm"></i>
        </div>
        <div>
            <h2 class="text-lg font-extrabold text-slate-800">Laporan</h2>
            <span class="text-[11px] text-slate-400 font-semibold">
                <i class="fas fa-calendar text-[9px] mr-1"></i>
                {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
            </span>
        </div>
    </div>
    <div class="flex items-center gap-2 no-print">
        <button onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-3 glass-card rounded-2xl text-[13px] font-bold text-slate-600 hover:bg-white hover:shadow-md transition-all">
            <i class="fas fa-print text-xs text-slate-400"></i> Cetak
        </button>
    </div>
</div>

<!-- Period Filter -->
<div class="glass-card rounded-3xl p-6 mb-6 no-print">
    <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Periode</label>
            <select name="period" onchange="toggleCustomDate(this.value)" class="px-4 py-3 border border-slate-200/60 rounded-2xl text-sm text-slate-700 font-medium focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 bg-slate-50/50">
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
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Dari</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-4 py-3 border border-slate-200/60 rounded-2xl text-sm font-medium focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 bg-slate-50/50">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Sampai</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-4 py-3 border border-slate-200/60 rounded-2xl text-sm font-medium focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 bg-slate-50/50">
            </div>
        </div>
        <button type="submit" class="px-6 py-3 bg-gradient-to-r from-primary to-purple-600 hover:shadow-lg hover:shadow-primary/25 hover:-translate-y-0.5 text-white rounded-2xl text-sm font-bold transition-all">
            <i class="fas fa-filter text-xs mr-1.5"></i> Filter
        </button>
    </form>
</div>

<!-- Summary Stats -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="stat-card glass-card rounded-3xl p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-bl from-emerald-50/80 to-transparent rounded-bl-[50px]"></div>
        <div class="relative">
            <div class="w-11 h-11 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-2xl flex items-center justify-center mb-3.5 shadow-lg shadow-emerald-500/20">
                <i class="fas fa-wallet text-white text-sm"></i>
            </div>
            <p class="text-lg font-extrabold text-slate-800">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5 font-bold">Pendapatan</p>
        </div>
    </div>

    <div class="stat-card glass-card rounded-3xl p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-bl from-blue-50/80 to-transparent rounded-bl-[50px]"></div>
        <div class="relative">
            <div class="w-11 h-11 bg-gradient-to-br from-blue-400 to-indigo-500 rounded-2xl flex items-center justify-center mb-3.5 shadow-lg shadow-blue-500/20">
                <i class="fas fa-shopping-cart text-white text-sm"></i>
            </div>
            <p class="text-lg font-extrabold text-slate-800">{{ $totalOrders }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5 font-bold">Total Pesanan</p>
        </div>
    </div>

    <div class="stat-card glass-card rounded-3xl p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-bl from-green-50/80 to-transparent rounded-bl-[50px]"></div>
        <div class="relative">
            <div class="w-11 h-11 bg-gradient-to-br from-green-400 to-emerald-500 rounded-2xl flex items-center justify-center mb-3.5 shadow-lg shadow-green-500/20">
                <i class="fas fa-check-circle text-white text-sm"></i>
            </div>
            <p class="text-lg font-extrabold text-slate-800">{{ $completedOrders }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5 font-bold">Selesai</p>
        </div>
    </div>

    <div class="stat-card glass-card rounded-3xl p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-bl from-red-50/80 to-transparent rounded-bl-[50px]"></div>
        <div class="relative">
            <div class="w-11 h-11 bg-gradient-to-br from-red-400 to-rose-500 rounded-2xl flex items-center justify-center mb-3.5 shadow-lg shadow-red-500/20">
                <i class="fas fa-times-circle text-white text-sm"></i>
            </div>
            <p class="text-lg font-extrabold text-slate-800">{{ $cancelledOrders }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5 font-bold">Dibatalkan</p>
        </div>
    </div>

    <div class="stat-card glass-card rounded-3xl p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-bl from-violet-50/80 to-transparent rounded-bl-[50px]"></div>
        <div class="relative">
            <div class="w-11 h-11 bg-gradient-to-br from-violet-400 to-purple-500 rounded-2xl flex items-center justify-center mb-3.5 shadow-lg shadow-violet-500/20">
                <i class="fas fa-user-plus text-white text-sm"></i>
            </div>
            <p class="text-lg font-extrabold text-slate-800">{{ $newUsers }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5 font-bold">User Baru</p>
        </div>
    </div>
</div>

<!-- Order Status Breakdown -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
    <div class="glass-card rounded-3xl overflow-hidden hover-lift">
        <div class="px-7 py-6 border-b border-slate-100/60">
            <h3 class="text-sm font-extrabold text-slate-800">Status Pesanan</h3>
        </div>
        <div class="px-7 py-6">
            @php
                $statusConfig = [
                    'pending' => ['label' => 'Menunggu', 'color' => 'amber', 'icon' => 'fa-clock'],
                    'processing' => ['label' => 'Diproses', 'color' => 'blue', 'icon' => 'fa-spinner'],
                    'completed' => ['label' => 'Selesai', 'color' => 'emerald', 'icon' => 'fa-check'],
                    'cancelled' => ['label' => 'Dibatalkan', 'color' => 'red', 'icon' => 'fa-times'],
                ];
            @endphp
            <div class="space-y-5">
                @foreach($statusConfig as $key => $cfg)
                    @php
                        $data = $ordersByStatus[$key] ?? null;
                        $count = $data ? $data->total : 0;
                        $amount = $data ? $data->amount : 0;
                        $pct = $totalOrders > 0 ? round(($count / $totalOrders) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-{{ $cfg['color'] }}-50 rounded-xl flex items-center justify-center border border-{{ $cfg['color'] }}-100/50">
                                    <i class="fas {{ $cfg['icon'] }} text-{{ $cfg['color'] }}-500 text-[10px]"></i>
                                </div>
                                <span class="text-[13px] text-slate-700 font-bold">{{ $cfg['label'] }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[13px] font-extrabold text-slate-800">{{ $count }}</span>
                                <span class="text-[10px] text-slate-400 font-bold ml-1">({{ $pct }}%)</span>
                            </div>
                        </div>
                        <div class="w-full bg-slate-100/80 rounded-full h-2">
                            <div class="bg-{{ $cfg['color'] }}-500 h-2 rounded-full transition-all" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Revenue by Category -->
    <div class="glass-card rounded-3xl overflow-hidden hover-lift">
        <div class="px-7 py-6 border-b border-slate-100/60">
            <h3 class="text-sm font-extrabold text-slate-800">Pendapatan per Kategori</h3>
        </div>
        <div class="px-7 py-6">
            @if($revenueByCategory->isEmpty())
                <div class="text-center py-8">
                    <div class="w-14 h-14 bg-gradient-to-br from-slate-50 to-indigo-50 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-slate-100/50">
                        <i class="fas fa-chart-pie text-slate-300 text-lg"></i>
                    </div>
                    <p class="text-sm text-slate-400 font-bold">Belum ada data</p>
                </div>
            @else
                @php $maxRevenue = $revenueByCategory->max('total_revenue'); @endphp
                <div class="space-y-5">
                    @foreach($revenueByCategory as $cat)
                        @php $catPct = $maxRevenue > 0 ? round(($cat->total_revenue / $maxRevenue) * 100) : 0; @endphp
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[13px] text-slate-700 font-bold">{{ $cat->name }}</span>
                                <div class="text-right">
                                    <span class="text-[12px] font-extrabold text-slate-800">Rp {{ number_format($cat->total_revenue, 0, ',', '.') }}</span>
                                    <span class="text-[10px] text-slate-400 font-bold ml-1">({{ $cat->total_sold }} terjual)</span>
                                </div>
                            </div>
                            <div class="w-full bg-slate-100/80 rounded-full h-2">
                                <div class="bg-gradient-to-r from-primary to-purple-500 h-2 rounded-full" style="width: {{ $catPct }}%"></div>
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
<div class="glass-card rounded-3xl overflow-hidden mb-6 hover-lift">
    <div class="px-7 py-6 border-b border-slate-100/60">
        <h3 class="text-sm font-extrabold text-slate-800">Grafik Pendapatan Harian</h3>
    </div>
    <div class="px-7 py-6">
        @php $maxDaily = $dailyRevenue->max('total'); @endphp
        <div class="flex items-end gap-1.5 h-44 overflow-x-auto">
            @foreach($dailyRevenue as $day)
                @php
                    $barH = $maxDaily > 0 ? max(4, round(($day->total / $maxDaily) * 150)) : 4;
                @endphp
                <div class="flex flex-col items-center flex-1 min-w-[28px] group relative">
                    <div class="absolute bottom-full mb-2 hidden group-hover:block bg-slate-800 text-white text-[10px] px-3 py-1.5 rounded-xl whitespace-nowrap z-10 shadow-xl font-medium">
                        Rp {{ number_format($day->total, 0, ',', '.') }}<br>{{ $day->orders }} pesanan
                        <div class="absolute left-1/2 -translate-x-1/2 top-full w-2 h-2 bg-slate-800 rotate-45"></div>
                    </div>
                    <div class="w-full max-w-[22px] bg-gradient-to-t from-primary/80 to-purple-400/80 hover:from-primary hover:to-purple-500 rounded-t-lg transition-all cursor-pointer shadow-sm" style="height: {{ $barH }}px"></div>
                    <span class="text-[8px] text-slate-400 mt-1.5 whitespace-nowrap font-bold">{{ \Carbon\Carbon::parse($day->date)->format('d/m') }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Tables Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
    <!-- Top Selling Books -->
    <div class="glass-card rounded-3xl overflow-hidden hover-lift">
        <div class="px-7 py-6 border-b border-slate-100/60">
            <h3 class="text-sm font-extrabold text-slate-800">Buku Terlaris</h3>
        </div>
        @if($topBooks->isEmpty())
            <div class="text-center py-10">
                <div class="w-14 h-14 bg-gradient-to-br from-slate-50 to-indigo-50 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-slate-100/50">
                    <i class="fas fa-book text-slate-300 text-lg"></i>
                </div>
                <p class="text-sm text-slate-400 font-bold">Belum ada data penjualan</p>
            </div>
        @else
            <div class="divide-y divide-slate-100/50">
                @foreach($topBooks as $i => $book)
                <div class="px-7 py-4 flex items-center gap-3.5 hover:bg-primary/[0.02] transition-colors">
                    <span class="text-xs font-extrabold w-6 text-center {{ $i < 3 ? 'text-white bg-gradient-to-br from-primary to-purple-600 rounded-lg w-7 h-7 flex items-center justify-center shadow-sm shadow-primary/20' : 'text-slate-300' }}">#{{ $i + 1 }}</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-bold text-slate-800 truncate">{{ $book->title }}</p>
                        <p class="text-[11px] text-slate-400 font-medium">{{ $book->author }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-[13px] font-extrabold text-slate-800">{{ $book->total_sold }} terjual</p>
                        <p class="text-[10px] text-slate-400 font-medium">Rp {{ number_format($book->total_revenue, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Top Customers -->
    <div class="glass-card rounded-3xl overflow-hidden hover-lift">
        <div class="px-7 py-6 border-b border-slate-100/60">
            <h3 class="text-sm font-extrabold text-slate-800">Pelanggan Teratas</h3>
        </div>
        @if($topCustomers->isEmpty())
            <div class="text-center py-10">
                <div class="w-14 h-14 bg-gradient-to-br from-slate-50 to-indigo-50 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-slate-100/50">
                    <i class="fas fa-users text-slate-300 text-lg"></i>
                </div>
                <p class="text-sm text-slate-400 font-bold">Belum ada data</p>
            </div>
        @else
            <div class="divide-y divide-slate-100/50">
                @foreach($topCustomers as $i => $customer)
                <div class="px-7 py-4 flex items-center gap-3.5 hover:bg-primary/[0.02] transition-colors">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary/10 to-purple-100 rounded-2xl flex items-center justify-center text-primary text-xs font-extrabold shrink-0 border border-primary/10 shadow-sm">
                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-bold text-slate-800 truncate">{{ $customer->name }}</p>
                        <p class="text-[11px] text-slate-400 font-medium">{{ $customer->email }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-[13px] font-extrabold text-slate-800">Rp {{ number_format($customer->total_spent, 0, ',', '.') }}</p>
                        <p class="text-[10px] text-slate-400 font-medium">{{ $customer->total_orders }} pesanan</p>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- Low Stock Alert -->
@if($lowStockBooks->isNotEmpty())
<div class="glass-card rounded-3xl overflow-hidden mb-6 hover-lift">
    <div class="px-7 py-6 border-b border-slate-100/60 flex items-center gap-3">
        <div class="w-9 h-9 bg-gradient-to-br from-amber-400 to-orange-500 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/20">
            <i class="fas fa-exclamation-triangle text-white text-xs"></i>
        </div>
        <h3 class="text-sm font-extrabold text-slate-800">Peringatan Stok Rendah</h3>
        <span class="text-[10px] text-slate-400 font-bold bg-amber-50 px-2 py-0.5 rounded-lg border border-amber-200/50">≤ 10 item</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gradient-to-r from-slate-50/80 to-indigo-50/30">
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Buku</th>
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Penulis</th>
                    <th class="px-7 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sisa Stok</th>
                    <th class="px-7 py-4 text-right text-[10px] font-bold text-slate-400 uppercase tracking-wider">Harga</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100/50">
                @foreach($lowStockBooks as $book)
                <tr class="hover:bg-primary/[0.02] transition-colors">
                    <td class="px-7 py-4 font-bold text-slate-800 text-[13px]">{{ $book->title }}</td>
                    <td class="px-7 py-4 text-slate-500 text-[13px] font-medium">{{ $book->author }}</td>
                    <td class="px-7 py-4 text-center">
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-bold border shadow-sm {{ $book->stock <= 3 ? 'bg-red-50 text-red-600 border-red-200/50 shadow-red-100' : 'bg-amber-50 text-amber-600 border-amber-200/50 shadow-amber-100' }}">
                            {{ $book->stock }}
                        </span>
                    </td>
                    <td class="px-7 py-4 text-right text-slate-800 text-[13px] font-bold">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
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
