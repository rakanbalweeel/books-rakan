@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('subtitle', 'Pesan dari ' . $contact->name)

@section('content')
<div class="flex items-center justify-between mb-6">
    <a href="{{ route('admin.contacts.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-slate-600 transition">
        <i class="fas fa-arrow-left text-xs"></i> Kembali
    </a>
    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
          onsubmit="return confirm('Hapus pesan ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="inline-flex items-center gap-2 text-red-400 hover:text-red-600 text-sm font-medium transition">
            <i class="fas fa-trash text-xs"></i> Hapus
        </button>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <!-- Header -->
    <div class="px-7 py-5 border-b border-slate-100 bg-slate-50/50">
        <h2 class="text-base font-bold text-slate-900 mb-2">{{ $contact->subject }}</h2>
        <div class="flex flex-wrap items-center gap-4 text-[12px] text-slate-400">
            <span class="flex items-center gap-1.5"><i class="fas fa-user text-[10px]"></i> {{ $contact->name }}</span>
            <span class="flex items-center gap-1.5"><i class="fas fa-envelope text-[10px]"></i> {{ $contact->email }}</span>
            <span class="flex items-center gap-1.5"><i class="fas fa-clock text-[10px]"></i> {{ $contact->created_at->format('d M Y, H:i') }}</span>
        </div>
    </div>

    <!-- Message -->
    <div class="px-7 py-6">
        <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-line">{{ $contact->message }}</p>
    </div>

    <!-- Reply -->
    <div class="px-7 py-4 border-t border-slate-100 bg-slate-50/30">
        <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}"
           class="inline-flex items-center gap-2 bg-gradient-to-r from-primary to-primary-dark hover:shadow-lg hover:shadow-primary/20 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all">
            <i class="fas fa-reply text-xs"></i> Balas via Email
        </a>
    </div>
</div>
@endsection
