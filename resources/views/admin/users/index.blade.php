@extends('layouts.admin')
@section('title', 'Daftar User')
@section('subtitle', 'Kelola pengguna yang terdaftar')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 bg-gradient-to-br from-primary to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-primary/20">
            <i class="fas fa-users text-white text-sm"></i>
        </div>
        <div>
            <h2 class="text-lg font-extrabold text-slate-800">Pengguna</h2>
            <p class="text-[11px] font-semibold text-slate-400">{{ $users->total() }} user terdaftar</p>
        </div>
    </div>
</div>

<div class="glass-card rounded-3xl overflow-hidden hover-lift">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gradient-to-r from-slate-50/80 to-indigo-50/30">
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider w-12">#</th>
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama</th>
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Email</th>
                    <th class="px-7 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pesanan</th>
                    <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100/50">
                @forelse($users as $index => $user)
                <tr class="hover:bg-primary/[0.02] transition-colors">
                    <td class="px-7 py-4 text-xs text-slate-400 font-medium">{{ $users->firstItem() + $index }}</td>
                    <td class="px-7 py-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 bg-gradient-to-br from-primary/10 to-purple-100 rounded-2xl flex items-center justify-center text-primary text-xs font-extrabold border border-primary/10 shadow-sm">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="font-bold text-slate-800 text-[13px]">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="px-7 py-4 text-[13px] text-slate-500 font-medium">{{ $user->email }}</td>
                    <td class="px-7 py-4 text-center">
                        <span class="inline-flex items-center bg-blue-50 text-blue-600 px-3 py-1.5 rounded-full text-[11px] font-bold border border-blue-200/50 shadow-sm shadow-blue-100">{{ $user->orders_count }}</span>
                    </td>
                    <td class="px-7 py-4 text-[13px] text-slate-400 font-medium">{{ $user->created_at->format('d M Y, H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-7 py-16 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-gradient-to-br from-slate-50 to-indigo-50 rounded-3xl flex items-center justify-center mb-4 border border-slate-100/50 shadow-sm">
                                <i class="fas fa-users text-slate-300 text-xl"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-400">Belum ada user terdaftar</p>
                            <p class="text-[11px] text-slate-300 mt-1">Pengguna baru akan muncul di sini</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="px-7 py-5 border-t border-slate-100/60">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
