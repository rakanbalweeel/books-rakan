@extends('layouts.admin')

@section('title', 'Chat: ' . $user->name)
@section('subtitle', $user->email)

@push('styles')
<style>
    .chat-box { height: calc(100vh - 280px); min-height: 400px; }
    .chat-scroll { overflow-y: auto; scroll-behavior: smooth; }
    .chat-scroll::-webkit-scrollbar { width: 4px; }
    .chat-scroll::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .msg-admin-bubble { background: linear-gradient(135deg, #E23E32, #C62828); color: white; border-radius: 20px 20px 4px 20px; }
    .msg-user-bubble { background: #f1f5f9; color: #1e293b; border-radius: 20px 20px 20px 4px; }
    .msg-enter { animation: msgSlide 0.3s ease-out; }
    @keyframes msgSlide { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endpush

@section('content')
<!-- Back Button -->
<div class="mb-4">
    <a href="{{ route('admin.chats.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-slate-600 transition">
        <i class="fas fa-arrow-left text-xs"></i> Kembali
    </a>
</div>

<div class="chat-box flex flex-col bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3 bg-white">
        <div class="w-10 h-10 bg-gradient-to-br from-primary/10 to-primary/5 rounded-xl flex items-center justify-center text-primary font-bold text-sm border border-primary/10">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div>
            <h3 class="text-[13px] font-bold text-slate-900">{{ $user->name }}</h3>
            <p class="text-[11px] text-slate-400">{{ $user->email }}</p>
        </div>
        <div class="ml-auto">
            <button onclick="fetchMessages()" class="w-8 h-8 rounded-xl bg-slate-50 hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600 transition" title="Refresh">
                <i class="fas fa-arrows-rotate text-xs"></i>
            </button>
        </div>
    </div>

    <!-- Messages -->
    <div class="flex-1 chat-scroll p-5 space-y-1" id="chatMessages">
        @if($messages->isEmpty())
            <div class="flex flex-col items-center justify-center h-full text-center" id="emptyState">
                <i class="fas fa-comments text-3xl text-slate-200 mb-3"></i>
                <p class="text-xs text-slate-400">Belum ada pesan dari {{ $user->name }}</p>
            </div>
        @else
            @php $lastDate = null; @endphp
            @foreach($messages as $msg)
                @if($lastDate !== $msg->created_at->format('d M Y'))
                    @php $lastDate = $msg->created_at->format('d M Y'); @endphp
                    <div class="flex justify-center my-3">
                        <span class="text-[10px] text-slate-400 bg-slate-50 px-3 py-1 rounded-full font-medium">{{ $msg->created_at->format('d M Y') }}</span>
                    </div>
                @endif
                <div class="flex {{ $msg->sender_type === 'admin' ? 'justify-end' : 'justify-start' }} msg-enter">
                    @if($msg->sender_type === 'user')
                        <div class="w-7 h-7 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400 shrink-0 mr-2 mt-1 text-[10px] font-semibold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="max-w-[70%]">
                        <div class="{{ $msg->sender_type === 'admin' ? 'msg-admin-bubble' : 'msg-user-bubble' }} px-4 py-2.5 text-[13px] leading-relaxed">
                            {{ $msg->message }}
                        </div>
                        <p class="text-[10px] text-slate-300 mt-1 {{ $msg->sender_type === 'admin' ? 'text-right' : 'text-left' }}">
                            {{ $msg->created_at->format('H:i') }}
                        </p>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Input -->
    <div class="px-5 py-4 border-t border-slate-100 bg-white">
        <form action="{{ route('admin.chats.store', $user) }}" method="POST" id="chatForm" class="flex items-end gap-3">
            @csrf
            <div class="flex-1">
                <textarea name="message" id="messageInput" rows="1"
                    class="w-full bg-slate-50/80 rounded-xl px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 border border-slate-200 focus:ring-2 focus:ring-primary/10 focus:border-primary/30 transition resize-none outline-none"
                    placeholder="Ketik balasan..." maxlength="1000"
                    style="min-height: 42px; max-height: 120px;"
                    onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();document.getElementById('chatForm').submit()}"
                    oninput="this.style.height='auto';this.style.height=Math.min(this.scrollHeight,120)+'px'"
                    required></textarea>
            </div>
            <button type="submit" class="h-[42px] px-5 bg-primary hover:bg-primary-dark rounded-xl text-white text-sm font-semibold transition flex items-center gap-2 shadow-sm shadow-primary/20">
                <i class="fas fa-paper-plane text-xs"></i> Kirim
            </button>
        </form>
        @error('message')
            <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>
@endsection

@push('scripts')
<script>
    const chatMessages = document.getElementById('chatMessages');

    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    scrollToBottom();

    function fetchMessages() {
        fetch('{{ route("admin.chats.fetch", $user) }}')
            .then(r => r.json())
            .then(messages => {
                if (!messages.length) return;

                const emptyState = document.getElementById('emptyState');
                if (emptyState) emptyState.remove();

                let html = '';
                let lastDate = null;
                const userName = @json(strtoupper(substr($user->name, 0, 1)));

                messages.forEach(msg => {
                    if (lastDate !== msg.date) {
                        lastDate = msg.date;
                        html += `<div class="flex justify-center my-3">
                            <span class="text-[10px] text-slate-400 bg-slate-50 px-3 py-1 rounded-full font-medium">${msg.date}</span>
                        </div>`;
                    }

                    const isAdmin = msg.sender_type === 'admin';
                    const avatarHtml = !isAdmin ? `<div class="w-7 h-7 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400 shrink-0 mr-2 mt-1 text-[10px] font-semibold">${userName}</div>` : '';

                    html += `<div class="flex ${isAdmin ? 'justify-end' : 'justify-start'} msg-enter">
                        ${avatarHtml}
                        <div class="max-w-[70%]">
                            <div class="${isAdmin ? 'msg-admin-bubble' : 'msg-user-bubble'} px-4 py-2.5 text-[13px] leading-relaxed">${msg.message}</div>
                            <p class="text-[10px] text-slate-300 mt-1 ${isAdmin ? 'text-right' : 'text-left'}">${msg.time}</p>
                        </div>
                    </div>`;
                });

                chatMessages.innerHTML = html;
                scrollToBottom();
            })
            .catch(() => {});
    }

    setInterval(fetchMessages, 5000);
    document.getElementById('messageInput').focus();
</script>
@endpush
