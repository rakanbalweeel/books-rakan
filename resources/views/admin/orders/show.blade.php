@extends('layouts.admin')
@section('title', 'Detail Pesanan')
@section('subtitle', 'Pesanan ' . $order->order_number)

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-slate-600 transition">
        <i class="fas fa-arrow-left text-xs"></i> Kembali
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Details -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Order Info Card -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-bold text-slate-900 text-base">{{ $order->order_number }}</h3>
                @php
                    $statusStyles = [
                        'pending' => 'bg-amber-50 text-amber-600 border-amber-200',
                        'processing' => 'bg-blue-50 text-blue-600 border-blue-200',
                        'completed' => 'bg-emerald-50 text-emerald-600 border-emerald-200',
                        'cancelled' => 'bg-red-50 text-red-600 border-red-200',
                    ];
                    $statusLabelsMap = ['pending' => 'Menunggu', 'processing' => 'Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
                @endphp
                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[12px] font-semibold border {{ $statusStyles[$order->status] ?? '' }}">
                    {{ $statusLabelsMap[$order->status] ?? ucfirst($order->status) }}
                </span>
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div class="bg-slate-50/50 rounded-xl p-4">
                    <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider mb-1">Tanggal Order</p>
                    <p class="font-semibold text-slate-900 text-sm">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div class="bg-slate-50/50 rounded-xl p-4">
                    <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider mb-1">Total</p>
                    <p class="font-extrabold text-slate-900 text-lg">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            </div>
            @if($order->shipping_address)
            <div class="mt-4 bg-slate-50/50 rounded-xl p-4">
                <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider mb-1">Alamat Pengiriman</p>
                <p class="text-sm text-slate-700">{{ $order->shipping_address }}</p>
            </div>
            @endif
            @if($order->notes)
            <div class="mt-4 bg-amber-50/50 rounded-xl p-4 border border-amber-100/50">
                <p class="text-[11px] font-medium text-amber-500 uppercase tracking-wider mb-1">Catatan</p>
                <p class="text-sm text-slate-700">{{ $order->notes }}</p>
            </div>
            @endif
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Item Pesanan <span class="text-slate-400 font-normal">({{ $order->items->count() }})</span></h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Buku</th>
                            <th class="px-6 py-3.5 text-right text-[10px] font-bold text-slate-400 uppercase tracking-wider">Harga</th>
                            <th class="px-6 py-3.5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Qty</th>
                            <th class="px-6 py-3.5 text-right text-[10px] font-bold text-slate-400 uppercase tracking-wider">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($order->items as $item)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($item->book && $item->book->cover_image)
                                        <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="w-10 h-14 object-cover rounded-lg shadow-sm">
                                    @else
                                        <div class="w-10 h-14 bg-gradient-to-br from-slate-100 to-slate-50 rounded-lg flex items-center justify-center border border-slate-100">
                                            <i class="fas fa-book text-slate-300 text-xs"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-slate-900 text-[13px]">{{ $item->book->title ?? 'Buku dihapus' }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $item->book->author ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right text-[13px] text-slate-500">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center text-[13px] text-slate-600 font-medium">{{ $item->quantity }}</td>
                            <td class="px-6 py-4 text-right font-semibold text-slate-900 text-[13px]">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-50/80">
                            <td colspan="3" class="px-6 py-4 text-right text-sm font-bold text-slate-700">Grand Total</td>
                            <td class="px-6 py-4 text-right font-extrabold text-slate-900 text-base">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Customer Info -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Info Customer</h3>
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-gradient-to-br from-primary/10 to-primary/5 rounded-xl flex items-center justify-center text-primary font-bold border border-primary/10">
                    {{ strtoupper(substr($order->user->name ?? '?', 0, 1)) }}
                </div>
                <div>
                    <p class="font-semibold text-slate-900 text-[13px]">{{ $order->user->name ?? '-' }}</p>
                    <p class="text-[11px] text-slate-400">{{ $order->user->email ?? '' }}</p>
                </div>
            </div>
        </div>

        <!-- Update Status -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Update Status</h3>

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

            <div class="mb-5">
                @if($isCancelled)
                    <div class="flex items-center gap-3 p-3 bg-red-50 rounded-xl">
                        <div class="w-9 h-9 bg-red-100 rounded-full flex items-center justify-center shrink-0">
                            <i class="fas fa-ban text-red-500 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-red-700">Pesanan Dibatalkan</p>
                            <p class="text-[11px] text-red-400">Status tidak bisa diubah lagi</p>
                        </div>
                    </div>
                @else
                    <div class="flex items-center justify-between relative">
                        {{-- Line --}}
                        <div class="absolute top-[18px] left-[24px] right-[24px] h-[2px] bg-gray-100 z-0"></div>
                        <div class="absolute top-[18px] left-[24px] h-[2px] bg-primary z-0 transition-all" style="width: {{ $currentIndex !== false ? ($currentIndex / (count($steps) - 1)) * (100 - 20) : 0 }}%"></div>

                        @foreach($steps as $i => $step)
                            @php
                                $isDone = $currentIndex !== false && $i <= $currentIndex;
                                $isCurrent = $i === $currentIndex;
                            @endphp
                            <div class="flex flex-col items-center z-10 relative">
                                <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold border-2 transition-all
                                    {{ $isDone ? 'bg-primary border-primary text-white' : 'bg-white border-gray-200 text-gray-300' }}
                                    {{ $isCurrent ? 'ring-4 ring-primary/10' : '' }}">
                                    <i class="fas {{ $stepIcons[$i] }}"></i>
                                </div>
                                <span class="text-[10px] mt-1.5 font-medium {{ $isDone ? 'text-primary' : 'text-gray-400' }}">{{ $stepLabels[$i] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if(empty($nextStatuses))
                @if(!$isCancelled)
                <div class="text-center py-2">
                    <p class="text-sm text-emerald-600 font-medium"><i class="fas fa-check-circle mr-1"></i> Pesanan telah selesai</p>
                    <p class="text-[11px] text-gray-400 mt-0.5">Status tidak bisa diubah lagi</p>
                </div>
                @endif
            @else
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" id="statusForm">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" id="selectedStatus" value="">

                    <div class="space-y-2">
                        @foreach($nextStatuses as $value => $label)
                            @php
                                $isCancel = $value === 'cancelled';
                                $btnClass = $isCancel
                                    ? 'border-red-200 text-red-600 hover:bg-red-50 hover:border-red-300'
                                    : 'border-primary/30 text-primary hover:bg-primary/5 hover:border-primary/50';
                                $iconClass = $isCancel ? 'fa-ban text-red-400' : ($value === 'processing' ? 'fa-arrow-right text-primary' : 'fa-check text-primary');
                            @endphp
                            <button type="button"
                                    onclick="confirmStatus('{{ $value }}', '{{ $label }}', {{ $isCancel ? 'true' : 'false' }})"
                                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl border {{ $btnClass }} transition text-sm font-medium">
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
            <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeStatusModal()"></div>
            <div class="relative bg-white rounded-2xl p-6 w-[340px] shadow-2xl mx-4" style="animation: fadeIn 0.2s ease-out">
                <div class="text-center">
                    <div id="modalIcon" class="w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-4"></div>
                    <h3 id="modalTitle" class="text-base font-semibold text-gray-900 mb-1"></h3>
                    <p id="modalDesc" class="text-sm text-gray-400"></p>
                </div>
                <div class="flex gap-3 mt-6">
                    <button onclick="closeStatusModal()" class="flex-1 px-4 py-2.5 rounded-lg text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 transition">Batal</button>
                    <button id="modalConfirmBtn" onclick="submitStatus()" class="flex-1 px-4 py-2.5 rounded-lg text-sm font-medium text-white transition"></button>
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
            icon.className = 'w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-4 bg-red-50';
            icon.innerHTML = '<i class="fas fa-times-circle text-2xl text-red-500"></i>';
            title.textContent = 'Batalkan Pesanan?';
            desc.textContent = 'Pesanan yang dibatalkan tidak dapat dikembalikan.';
            btn.textContent = 'Ya, Batalkan';
            btn.className = 'flex-1 px-4 py-2.5 rounded-lg text-sm font-medium text-white bg-red-500 hover:bg-red-600 transition';
        } else {
            icon.className = 'w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-4 bg-primary/10';
            icon.innerHTML = '<i class="fas fa-check-circle text-2xl" style="color:#E23E32"></i>';
            title.textContent = 'Ubah Status ke ' + label + '?';
            desc.textContent = 'Status pesanan akan diperbarui.';
            btn.textContent = 'Ya, Ubah';
            btn.className = 'flex-1 px-4 py-2.5 rounded-lg text-sm font-medium text-white transition';
            btn.style.backgroundColor = '#E23E32';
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
<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
</style>
@endpush
