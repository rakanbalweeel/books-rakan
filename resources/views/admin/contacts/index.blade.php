@extends('layouts.admin')

@section('title', 'Pesan Masuk')
@section('subtitle', 'Pesan dari pengunjung melalui halaman Contact')

@section('content')
<div class="mb-6">
    <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-3 py-1 rounded-lg">{{ $contacts->total() }} pesan</span>
</div>

<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-slate-50/50">
                <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">#</th>
                <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pengirim</th>
                <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Subjek</th>
                <th class="px-6 py-3.5 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3.5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3.5 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($contacts as $contact)
            <tr class="hover:bg-slate-50/50 transition {{ !$contact->is_read ? 'bg-blue-50/20' : '' }}">
                <td class="px-6 py-4 text-xs text-slate-400">{{ $loop->iteration + ($contacts->currentPage() - 1) * $contacts->perPage() }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-gradient-to-br from-slate-100 to-slate-50 rounded-xl flex items-center justify-center border border-slate-100 text-slate-500 text-[10px] font-bold">
                            {{ strtoupper(substr($contact->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-[13px] font-semibold text-slate-900 {{ !$contact->is_read ? 'font-bold' : '' }}">{{ $contact->name }}</p>
                            <p class="text-[11px] text-slate-400">{{ $contact->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-[13px] text-slate-600 {{ !$contact->is_read ? 'font-semibold' : '' }}">{{ Str::limit($contact->subject, 40) }}</td>
                <td class="px-6 py-4 text-[12px] text-slate-400">{{ $contact->created_at->format('d M Y, H:i') }}</td>
                <td class="px-6 py-4 text-center">
                    @if($contact->is_read)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-50 text-slate-400 border border-slate-100">Dibaca</span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-blue-50 text-blue-600 border border-blue-100">
                            <span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Baru
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 text-center">
                    <div class="flex items-center justify-center gap-1">
                        <a href="{{ route('admin.contacts.show', $contact) }}" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition" title="Lihat">
                            <i class="fas fa-eye text-xs"></i>
                        </a>
                        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                              onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 transition" title="Hapus">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-14 text-center">
                    <div class="flex flex-col items-center">
                        <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center mb-3">
                            <i class="fas fa-inbox text-slate-300 text-xl"></i>
                        </div>
                        <p class="text-sm font-medium text-slate-400">Belum ada pesan masuk</p>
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
