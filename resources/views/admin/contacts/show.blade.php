@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('content')
<div class="flex items-center justify-between mb-6">
    <a href="{{ route('admin.contacts.index') }}" class="text-sm text-gray-500 hover:text-primary transition">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Pesan Masuk
    </a>
    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
          onsubmit="return confirm('Hapus pesan ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">
            <i class="fas fa-trash-alt mr-1"></i> Hapus Pesan
        </button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50">
        <h2 class="text-lg font-bold text-gray-900 mb-1">{{ $contact->subject }}</h2>
        <div class="flex items-center gap-4 text-sm text-gray-500">
            <span><i class="fas fa-user mr-1"></i> {{ $contact->name }}</span>
            <span><i class="fas fa-envelope mr-1"></i> {{ $contact->email }}</span>
            <span><i class="fas fa-clock mr-1"></i> {{ $contact->created_at->format('d M Y, H:i') }}</span>
        </div>
    </div>

    <!-- Message -->
    <div class="px-6 py-6">
        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $contact->message }}</p>
    </div>

    <!-- Reply Link -->
    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
        <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}"
           class="inline-flex items-center gap-2 bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            <i class="fas fa-reply"></i> Balas via Email
        </a>
    </div>
</div>
@endsection
