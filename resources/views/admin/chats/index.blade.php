@extends('layouts.admin')

@section('title', 'Chat Pelanggan')
@section('subtitle', 'Kelola percakapan dengan pelanggan')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <div class="w-12 h-12 bg-gradient-to-br from-primary to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-primary/20">
        <i class="fas fa-comments text-white text-sm"></i>
    </div>
    <div>
        <h2 class="text-lg font-extrabold text-slate-800">Percakapan</h2>
        <p class="text-[11px] font-semibold text-slate-400">{{ count($chats) }} chat aktif</p>
    </div>
</div>

@if($chats->isEmpty())
    <div class="glass-card rounded-3xl p-14 text-center hover-lift">
        <div class="w-20 h-20 bg-gradient-to-br from-slate-50 to-indigo-50 rounded-3xl flex items-center justify-center mx-auto mb-5 border border-slate-100/50 shadow-sm">
            <i class="fas fa-comments text-3xl text-slate-300"></i>
        </div>
        <h3 class="text-sm font-extrabold text-slate-700 mb-1.5">Belum Ada Percakapan</h3>
        <p class="text-[12px] text-slate-400 font-medium">Percakapan akan muncul ketika pelanggan mengirim pesan</p>
    </div>
@else
    <div class="glass-card rounded-3xl overflow-hidden hover-lift">
        <div class="divide-y divide-slate-100/50">
            @foreach($chats as $user)
                @php
                    $lastMsg = $user->chatMessages->first();
                @endphp
                <a href="{{ route('admin.chats.show', $user) }}" class="flex items-center gap-4 px-7 py-5 hover:bg-primary/[0.02] transition-colors group">
                    <div class="relative">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary/10 to-purple-100 rounded-2xl flex items-center justify-center text-primary font-extrabold text-sm border border-primary/10 shadow-sm group-hover:shadow-md group-hover:shadow-primary/10 transition-all">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        @if($user->unread_count > 0)
                            <span class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-gradient-to-br from-red-500 to-rose-600 text-white text-[9px] font-bold rounded-full flex items-center justify-center border-2 border-white shadow-lg shadow-red-500/25 animate-pulse">{{ $user->unread_count }}</span>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <h4 class="text-[13px] font-bold text-slate-800 truncate">{{ $user->name }}</h4>
                            @if($lastMsg)
                                <span class="text-[10px] text-slate-400 shrink-0 ml-2 font-medium bg-slate-50 px-2 py-0.5 rounded-lg">{{ $lastMsg->created_at->diffForHumans(null, true) }}</span>
                            @endif
                        </div>
                        @if($lastMsg)
                            <p class="text-[12px] text-slate-400 truncate mt-1 font-medium">
                                @if($lastMsg->sender_type === 'admin')
                                    <span class="text-primary/50">Anda: </span>
                                @endif
                                {{ $lastMsg->message }}
                            </p>
                        @endif
                    </div>
                    <i class="fas fa-chevron-right text-[10px] text-slate-200 group-hover:text-primary/40 transition-colors"></i>
                </a>
            @endforeach
        </div>
    </div>
@endif
@endsection
