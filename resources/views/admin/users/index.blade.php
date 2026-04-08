@extends('layouts.admin')
@section('title', 'Daftar User')
@section('subtitle', 'Kelola pengguna yang terdaftar')

@section('content')
<div class="mb-6">
    <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-3 py-1 rounded-lg">{{ $users->total() }} user</span>
</div>

<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider w-12">#</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3.5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pesanan</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($users as $index => $user)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-6 py-4 text-xs text-slate-400">{{ $users->firstItem() + $index }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-gradient-to-br from-primary/10 to-primary/5 rounded-xl flex items-center justify-center text-primary text-xs font-bold border border-primary/10">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="font-semibold text-slate-900 text-[13px]">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-[13px] text-slate-500">{{ $user->email }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center bg-blue-50 text-blue-600 px-2.5 py-1 rounded-lg text-[11px] font-semibold border border-blue-100">{{ $user->orders_count }}</span>
                    </td>
                    <td class="px-6 py-4 text-[13px] text-slate-400">{{ $user->created_at->format('d M Y, H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-14 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center mb-3">
                                <i class="fas fa-users text-slate-300 text-xl"></i>
                            </div>
                            <p class="text-sm font-medium text-slate-400">Belum ada user terdaftar</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
