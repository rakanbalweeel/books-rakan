@extends('layouts.admin')
@section('title', 'Detail Pesanan')
@section('subtitle', 'Pesanan ' . $order->order_number)

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-primary transition font-semibold bg-white/50 hover:bg-white px-4 py-2 rounded-xl border border-slate-200/50">
        <i class="fas fa-arrow-left text-xs"></i> Kembali
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Details -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Order Info Card -->
        <div class="glass-card rounded-3xl p-7 hover-lift">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-primary to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-primary/20">
                        <i class="fas fa-receipt text-white text-sm"></i>
                    </div>
                    <h3 class="font-extrabold text-slate-800 text-lg">{{ $order->order_number }}</h3>
                </div>
                @php
                    $statusStyles = [
                        'pending' => 'bg-amber-50 text-amber-600 border-amber-200/60 shadow-amber-100',
                        'processing' => 'bg-blue-50 text-blue-600 border-blue-200/60 shadow-blue-100',
                        'completed' => 'bg-emerald-50 text-emerald-600 border-emerald-200/60 shadow-emerald-100',
                        'cancelled' => 'bg-red-50 text-red-600 border-red-200/60 shadow-red-100',
                    ];
                    $statusLabelsMap = ['pending' => 'Menunggu', 'processing' => 'Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
                @endphp
                <span class="inline-flex items-center px-4 py-2 rounded-full text-[12px] font-bold border shadow-sm {{ $statusStyles[$order->status] ?? '' }}">
                    {{ $statusLabelsMap[$order->status] ?? ucfirst($order->status) }}
                </span>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gradient-to-br from-slate-50/80 to-indigo-50/30 rounded-2xl p-5 border border-slate-100/50">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Tanggal Order</p>
                    <p class="font-bold text-slate-800 text-sm">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div class="bg-gradient-to-br from-emerald-50/50 to-teal-50/30 rounded-2xl p-5 border border-emerald-100/50">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Total</p>
                    <p class="font-extrabold text-slate-800 text-xl">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            </div>
            @if($order->shipping_address)
            <div class="mt-4 bg-gradient-to-br from-slate-50/80 to-blue-50/30 rounded-2xl p-5 border border-slate-100/50">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5"><i class="fas fa-map-marker-alt mr-1"></i>Alamat Pengiriman</p>
                <p class="text-sm text-slate-700 font-medium">{{ $order->shipping_address }}</p>
            </div>
            @endif
            @if($order->notes)
            <div class="mt-4 bg-gradient-to-br from-amber-50/50 to-orange-50/30 rounded-2xl p-5 border border-amber-200/50">
                <p class="text-[11px] font-bold text-amber-500 uppercase tracking-wider mb-1.5"><i class="fas fa-sticky-note mr-1"></i>Catatan</p>
                <p class="text-sm text-slate-700 font-medium">{{ $order->notes }}</p>
            </div>
            @endif
        </div>

        <!-- Order Items -->
        <div class="glass-card rounded-3xl overflow-hidden hover-lift">
            <div class="px-7 py-6 border-b border-slate-100/60">
                <h3 class="text-base font-extrabold text-slate-800">Item Pesanan <span class="text-slate-400 font-normal text-sm">({{ $order->items->count() }})</span></h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gradient-to-r from-slate-50/80 to-indigo-50/30">
                            <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Buku</th>
                            <th class="px-7 py-4 text-right text-[10px] font-bold text-slate-400 uppercase tracking-wider">Harga</th>
                            <th class="px-7 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Qty</th>
                            <th class="px-7 py-4 text-right text-[10px] font-bold text-slate-400 uppercase tracking-wider">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100/50">
                        @foreach($order->items as $item)
                        <tr class="hover:bg-primary/[0.02] transition-colors">
                            <td class="px-7 py-4">
                                <div class="flex items-center gap-3.5">
                                    @if($item->book && $item->book->cover_image)
                                        <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="w-11 h-[60px] object-cover rounded-xl shadow-md ring-2 ring-white">
                                    @else
                                        <div class="w-11 h-[60px] bg-gradient-to-br from-slate-100 to-indigo-50 rounded-xl flex items-center justify-center border border-slate-200/50">
                                            <i class="fas fa-book text-slate-300 text-xs"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-bold text-slate-800 text-[13px]">{{ $item->book->title ?? 'Buku dihapus' }}</p>
                                        <p class="text-[11px] text-slate-400 font-medium">{{ $item->book->author ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-7 py-4 text-right text-[13px] text-slate-500 font-medium">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="px-7 py-4 text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-slate-50 text-slate-700 text-[13px] font-bold border border-slate-100">{{ $item->quantity }}</span>
                            </td>
                            <td class="px-7 py-4 text-right font-bold text-slate-800 text-[13px]">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-gradient-to-r from-primary/5 to-purple-50/50">
                            <td colspan="3" class="px-7 py-5 text-right text-sm font-extrabold text-slate-700">Grand Total</td>
                            <td class="px-7 py-5 text-right font-extrabold text-primary text-lg">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Customer Info -->
        <div class="glass-card rounded-3xl p-7 hover-lift">
            <h3 class="text-sm font-extrabold text-slate-800 mb-5">Info Customer</h3>
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 bg-gradient-to-br from-primary/10 to-purple-100 rounded-2xl flex items-center justify-center text-primary font-extrabold border border-primary/10 shadow-sm">
                    {{ strtoupper(substr($order->user->name ?? '?', 0, 1)) }}
                </div>
                <div>
                    <p class="font-bold text-slate-800 text-[13px]">{{ $order->user->name ?? '-' }}</p>
                    <p class="text-[11px] text-slate-400 font-medium">{{ $order->user->email ?? '' }}</p>
                </div>
            </div>
        </div>

        <!-- Update Status -->
        <div class="glass-card rounded-3xl p-7 hover-lift">
            <h3 class="text-sm font-extrabold text-slate-800 mb-5">Update Status</h3>

            @php
                $steps = ['pending', 'processing', 'completed'];
                $isCancelled = $order->status === 'cancelled';
                $currentIndex = array_search($order->status, $steps);
                $transitions = [
                    'pending' => ['processing' => 'Proses Pesanan', 'cancelled' => 'Batalkan'],
                    'processing' => ['completed' => 'Selesaikan', 'cancelled' => 'Batalkan'],
                    'completed' => [],
                    'cancelled' => [],
                ];
                $nextStatuses = $transitions[$order->status] ?? [];
                $stepLabels = ['Pending', 'Diproses', 'Selesai'];
                $stepIcons = ['fa-clock', 'fa-spinner', 'fa-check'];
            @endphp

            <div class="mb-6">
                @if($isCancelled)
                    <div class="flex items-center gap-3.5 p-4 bg-gradient-to-r from-red-50 to-rose-50 rounded-2xl border border-red-200/50">
                        <div class="w-10 h-10 bg-gradient-to-br from-red-400 to-rose-500 rounded-xl flex items-center justify-center shrink-0 shadow-lg shadow-red-500/20">
                            <i class="fas fa-ban text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-red-700">Pesanan Dibatalkan</p>
                            <p class="text-[11px] text-red-400 font-medium">Status tidak bisa diubah lagi</p>
                        </div>
                    </div>
                @else
                    <div class="flex items-center justify-between relative">
                        <div class="absolute top-[20px] left-[24px] right-[24px] h-[3px] bg-gray-100 z-0 rounded-full"></div>
                        <div class="absolute top-[20px] left-[24px] h-[3px] bg-gradient-to-r from-primary to-purple-500 z-0 rounded-full transition-all" style="width: {{ $currentIndex !== false ? ($currentIndex / (count($steps) - 1)) * (100 - 20) : 0 }}%"></div>

                        @foreach($steps as $i => $step)
                            @php
                                $isDone = $currentIndex !== false && $i <= $currentIndex;
                                $isCurrent = $i === $currentIndex;
                            @endphp
                            <div class="flex flex-col items-center z-10 relative">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xs font-bold border-2 transition-all
                                    {{ $isDone ? 'bg-gradient-to-br from-primary to-purple-600 border-primary text-white shadow-lg shadow-primary/25' : 'bg-white border-gray-200 text-gray-300' }}
                                    {{ $isCurrent ? 'ring-4 ring-primary/15 scale-110' : '' }}">
                                    <i class="fas {{ $stepIcons[$i] }}"></i>
                                </div>
                                <span class="text-[10px] mt-2 font-bold {{ $isDone ? 'text-primary' : 'text-gray-400' }}">{{ $stepLabels[$i] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if(empty($nextStatuses))
                @if(!$isCancelled)
                <div class="text-center py-3 bg-gradient-to-r from-emerald-50 to-teal-50 rounded-2xl border border-emerald-200/50">
                    <p class="text-sm text-emerald-600 font-bold"><i class="fas fa-check-circle mr-1.5"></i>Pesanan telah selesai</p>
                    <p class="text-[11px] text-emerald-400 mt-0.5 font-medium">Status tidak bisa diubah lagi</p>
                </div>
                @endif
            @else
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" id="statusForm">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" id="selectedStatus" value="">

                    <div class="space-y-2.5">
                        @foreach($nextStatuses as $value => $label)
                            @php
                                $isCancel = $value === 'cancelled';
                                $btnClass = $isCancel
                                    ? 'border-red-200/60 text-red-600 hover:bg-red-50 hover:border-red-300'
                                    : 'border-primary/20 text-primary hover:bg-primary/5 hover:border-primary/40';
                                $iconClass = $isCancel ? 'fa-ban text-red-400' : ($value === 'processing' ? 'fa-arrow-right text-primary' : 'fa-check text-primary');
                            @endphp
                            <button type="button"
                                    onclick="confirmStatus('{{ $value }}', '{{ $label }}', {{ $isCancel ? 'true' : 'false' }})"
                                    class="w-full flex items-center gap-3.5 px-5 py-3.5 rounded-2xl border-2 {{ $btnClass }} transition-all text-sm font-bold hover:-translate-y-0.5 hover:shadow-sm">
                                <i class="fas {{ $iconClass }} text-xs w-4 text-center"></i>
                                {{ $label }}
                                <i class="fas fa-chevron-right text-[9px] ml-auto opacity-40"></i>
                            </button>
                        @endforeach
                    </div>
                </form>
            @endif
        </div>

        <!-- Status Confirmation Modal -->
        <div id="statusModal" class="hidden fixed inset-0 z-[99] flex items-center justify-center">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-md" onclick="closeStatusModal()"></div>
            <div class="relative bg-white rounded-3xl p-8 w-[380px] shadow-2xl mx-4" style="animation: fadeIn 0.25s cubic-bezier(.4,0,.2,1)">
                <div class="text-center">
                    <div id="modalIcon" class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5"></div>
                    <h3 id="modalTitle" class="text-lg font-extrabold text-gray-900 mb-1.5"></h3>
                    <p id="modalDesc" class="text-sm text-gray-400"></p>
                </div>
                <div class="flex gap-3 mt-7">
                    <button onclick="closeStatusModal()" class="flex-1 px-5 py-3 rounded-xl text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 transition">Batal</button>
                    <button id="modalConfirmBtn" onclick="submitStatus()" class="flex-1 px-5 py-3 rounded-xl text-sm font-bold text-white transition"></button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function confirmStatus(status, label, isCancel) {
        const modal = document.getElementById('statusModal');
        const icon = document.getElementById('modalIcon');
        const title = document.getElementById('modalTitle');
        const desc = document.getElementById('modalDesc');
        const btn = document.getElementById('modalConfirmBtn');
        document.getElementById('selectedStatus').value = status;

        if (isCancel) {
            icon.className = 'w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5 bg-gradient-to-br from-red-100 to-rose-50 shadow-lg shadow-red-100';
            icon.innerHTML = '<i class="fas fa-times-circle text-2xl text-red-500"></i>';
            title.textContent = 'Batalkan Pesanan?';
            desc.textContent = 'Pesanan yang dibatalkan tidak dapat dikembalikan.';
            btn.textContent = 'Ya, Batalkan';
            btn.className = 'flex-1 px-5 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 transition shadow-lg shadow-red-500/25';
        } else {
            icon.className = 'w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5 bg-gradient-to-br from-indigo-100 to-purple-50 shadow-lg shadow-indigo-100';
            icon.innerHTML = '<i class="fas fa-check-circle text-2xl text-primary"></i>';
            title.textContent = 'Ubah Status ke ' + label + '?';
            desc.textContent = 'Status pesanan akan diperbarui.';
            btn.textContent = 'Ya, Ubah';
            btn.className = 'flex-1 px-5 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-primary to-purple-600 hover:from-primary-dark hover:to-purple-700 transition shadow-lg shadow-primary/25';
        }

        modal.classList.remove('hidden');
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.add('hidden');
    }

    function submitStatus() {
        document.getElementById('statusForm').submit();
    }
</script>
@endpush
