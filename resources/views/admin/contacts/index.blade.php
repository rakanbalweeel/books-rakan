@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-900">Pesan Masuk</h2>
        <p class="text-sm text-gray-500 mt-1">Pesan dari pengunjung melalui halaman Contact</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase">
                <th class="px-6 py-3">#</th>
                <th class="px-6 py-3">Pengirim</th>
                <th class="px-6 py-3">Subjek</th>
                <th class="px-6 py-3">Tanggal</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($contacts as $contact)
            <tr class="hover:bg-gray-50 transition {{ !$contact->is_read ? 'bg-blue-50/30' : '' }}">
                <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration + ($contacts->currentPage() - 1) * $contacts->perPage() }}</td>
                <td class="px-6 py-4">
                    <p class="text-sm font-semibold text-gray-900 {{ !$contact->is_read ? 'font-bold' : '' }}">{{ $contact->name }}</p>
                    <p class="text-xs text-gray-500">{{ $contact->email }}</p>
                </td>
                <td class="px-6 py-4 text-sm text-gray-700 {{ !$contact->is_read ? 'font-semibold' : '' }}">{{ Str::limit($contact->subject, 40) }}</td>
                <td class="px-6 py-4 text-xs text-gray-500">{{ $contact->created_at->format('d M Y, H:i') }}</td>
                <td class="px-6 py-4">
                    @if($contact->is_read)
                        <span class="inline-block bg-gray-100 text-gray-600 text-xs font-medium px-2 py-1 rounded">Dibaca</span>
                    @else
                        <span class="inline-block bg-blue-100 text-blue-700 text-xs font-medium px-2 py-1 rounded">Baru</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-center">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('admin.contacts.show', $contact) }}" class="text-blue-600 hover:text-blue-800 text-sm" title="Lihat">
                            <i class="fas fa-eye"></i>
                        </a>
                        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                              onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm" title="Hapus">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                    <i class="fas fa-inbox text-3xl mb-2"></i>
                    <p>Belum ada pesan masuk</p>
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
