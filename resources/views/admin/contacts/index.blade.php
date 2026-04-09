@extends('layouts.admin')

@section('title', 'Pesan Masuk')
@section('subtitle', 'Pesan dari pengunjung melalui halaman Contact')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 bg-gradient-to-br from-primary to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-primary/20">
            <i class="fas fa-inbox text-white text-sm"></i>
        </div>
        <div>
            <h2 class="text-lg font-extrabold text-slate-800">Inbox</h2>
            <p class="text-[11px] font-semibold text-slate-400">{{ $contacts->total() }} pesan</p>
        </div>
    </div>
</div>

<div class="glass-card rounded-3xl overflow-hidden hover-lift">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gradient-to-r from-slate-50/80 to-indigo-50/30">
                <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">#</th>
                <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pengirim</th>
                <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Subjek</th>
                <th class="px-7 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                <th class="px-7 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</th>
                <th class="px-7 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100/50">
            @forelse($contacts as $contact)
            <tr class="hover:bg-primary/[0.02] transition-colors {{ !$contact->is_read ? 'bg-primary/[0.02]' : '' }}">
                <td class="px-7 py-4 text-xs text-slate-400 font-medium">{{ $loop->iteration + ($contacts->currentPage() - 1) * $contacts->perPage() }}</td>
                <td class="px-7 py-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 bg-gradient-to-br {{ !$contact->is_read ? 'from-primary/15 to-purple-100 text-primary border-primary/10' : 'from-slate-100 to-slate-50 text-slate-400 border-slate-100/50' }} rounded-2xl flex items-center justify-center border text-[11px] font-extrabold shadow-sm">
                            {{ strtoupper(substr($contact->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-[13px] text-slate-800 {{ !$contact->is_read ? 'font-extrabold' : 'font-semibold' }}">{{ $contact->name }}</p>
                            <p class="text-[11px] text-slate-400 font-medium">{{ $contact->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-7 py-4 text-[13px] text-slate-600 {{ !$contact->is_read ? 'font-bold' : 'font-medium' }}">{{ Str::limit($contact->subject, 40) }}</td>
                <td class="px-7 py-4 text-[12px] text-slate-400 font-medium">{{ $contact->created_at->format('d M Y, H:i') }}</td>
                <td class="px-7 py-4 text-center">
                    @if($contact->is_read)
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-bold bg-slate-50 text-slate-400 border border-slate-200/50 shadow-sm">Dibaca</span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-600 border border-blue-200/50 shadow-sm shadow-blue-100">
                            <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span> Baru
                        </span>
                    @endif
                </td>
                <td class="px-7 py-4 text-center">
                    <div class="flex items-center justify-center gap-1.5">
                        <a href="{{ route('admin.contacts.show', $contact) }}" class="w-9 h-9 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all hover:shadow-sm" title="Lihat">
                            <i class="fas fa-eye text-xs"></i>
                        </a>
                        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                              onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-9 h-9 rounded-xl flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all hover:shadow-sm" title="Hapus">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-7 py-16 text-center">
                    <div class="flex flex-col items-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-slate-50 to-indigo-50 rounded-3xl flex items-center justify-center mb-4 border border-slate-100/50 shadow-sm">
                            <i class="fas fa-inbox text-slate-300 text-xl"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-400">Belum ada pesan masuk</p>
                        <p class="text-[11px] text-slate-300 mt-1">Pesan dari pengunjung akan muncul di sini</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($contacts->hasPages())
<div class="mt-6">
    {{ $contacts->links('pagination::tailwind') }}
</div>
@endif
@endsection
