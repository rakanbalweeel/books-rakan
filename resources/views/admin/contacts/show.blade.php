@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('subtitle', 'Pesan dari ' . $contact->name)

@section('content')
<div class="flex items-center justify-between mb-6">
    <a href="{{ route('admin.contacts.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-primary transition font-semibold bg-white/50 hover:bg-white px-4 py-2 rounded-xl border border-slate-200/50">
        <i class="fas fa-arrow-left text-xs"></i> Kembali
    </a>
    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
          onsubmit="return confirm('Hapus pesan ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="inline-flex items-center gap-2 text-red-400 hover:text-red-600 text-sm font-bold transition bg-red-50/50 hover:bg-red-50 px-4 py-2 rounded-xl border border-red-200/50">
            <i class="fas fa-trash text-xs"></i> Hapus
        </button>
    </form>
</div>

<div class="glass-card rounded-3xl overflow-hidden hover-lift">
    <!-- Header -->
    <div class="px-7 py-6 border-b border-slate-100/60 bg-gradient-to-r from-slate-50/80 to-indigo-50/30">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 bg-gradient-to-br from-primary to-purple-600 rounded-2xl flex items-center justify-center text-white font-extrabold text-sm shadow-lg shadow-primary/20 shrink-0">
                {{ strtoupper(substr($contact->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <h2 class="text-lg font-extrabold text-slate-800 mb-2">{{ $contact->subject }}</h2>
                <div class="flex flex-wrap items-center gap-4 text-[12px] text-slate-400 font-medium">
                    <span class="flex items-center gap-1.5"><i class="fas fa-user text-[10px] text-primary/40"></i> {{ $contact->name }}</span>
                    <span class="flex items-center gap-1.5"><i class="fas fa-envelope text-[10px] text-primary/40"></i> {{ $contact->email }}</span>
                    <span class="flex items-center gap-1.5"><i class="fas fa-clock text-[10px] text-primary/40"></i> {{ $contact->created_at->format('d M Y, H:i') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Message -->
    <div class="px-7 py-7">
        <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-line font-medium">{{ $contact->message }}</p>
    </div>

    <!-- Reply -->
    <div class="px-7 py-5 border-t border-slate-100/60 bg-gradient-to-r from-slate-50/30 to-indigo-50/20">
        <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}"
           class="inline-flex items-center gap-2.5 bg-gradient-to-r from-primary to-purple-600 hover:shadow-lg hover:shadow-primary/25 text-white px-6 py-3 rounded-2xl text-sm font-bold transition-all hover:-translate-y-0.5">
            <i class="fas fa-reply text-xs"></i> Balas via Email
        </a>
    </div>
</div>
@endsection
