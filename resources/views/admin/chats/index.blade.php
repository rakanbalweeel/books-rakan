@extends('layouts.admin')

@section('title', 'Chat Pelanggan')
@section('subtitle', 'Kelola percakapan dengan pelanggan')

@section('content')
@if($chats->isEmpty())
    <div class="bg-white rounded-2xl border border-slate-100 p-12 text-center">
        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-comments text-2xl text-slate-300"></i>
        </div>
        <h3 class="text-sm font-bold text-slate-700 mb-1">Belum Ada Percakapan</h3>
        <p class="text-[12px] text-slate-400">Percakapan akan muncul ketika pelanggan mengirim pesan</p>
    </div>
@else
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="divide-y divide-slate-50">
            @foreach($chats as $user)
                @php
                    $lastMsg = $user->chatMessages->first();
                @endphp
                <a href="{{ route('admin.chats.show', $user) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50/50 transition">
                    <div class="relative">
                        <div class="w-11 h-11 bg-gradient-to-br from-primary/10 to-primary/5 rounded-xl flex items-center justify-center text-primary font-bold text-sm border border-primary/10">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        @if($user->unread_count > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center border-2 border-white shadow-sm">{{ $user->unread_count }}</span>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <h4 class="text-[13px] font-semibold text-slate-900 truncate">{{ $user->name }}</h4>
                            @if($lastMsg)
                                <span class="text-[10px] text-slate-400 shrink-0 ml-2">{{ $lastMsg->created_at->diffForHumans(null, true) }}</span>
                            @endif
                        </div>
                        @if($lastMsg)
                            <p class="text-[12px] text-slate-400 truncate mt-0.5">
                                @if($lastMsg->sender_type === 'admin')
                                    <span class="text-slate-300">Anda: </span>
                                @endif
                                {{ $lastMsg->message }}
                            </p>
                        @endif
                    </div>
                    <i class="fas fa-chevron-right text-[10px] text-slate-200"></i>
                </a>
            @endforeach
        </div>
    </div>
@endif
@endsection
