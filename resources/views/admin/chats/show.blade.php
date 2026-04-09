@extends('layouts.admin')

@section('title', 'Chat: ' . $user->name)
@section('subtitle', $user->email)

@push('styles')
<style>
    .chat-box { height: calc(100vh - 280px); min-height: 400px; }
    .chat-scroll { overflow-y: auto; scroll-behavior: smooth; }
    .chat-scroll::-webkit-scrollbar { width: 5px; }
    .chat-scroll::-webkit-scrollbar-track { background: transparent; }
    .chat-scroll::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .chat-scroll::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    .msg-admin-bubble { background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; border-radius: 20px 20px 4px 20px; }
    .msg-user-bubble { background: rgba(255,255,255,0.9); color: #1e293b; border-radius: 20px 20px 20px 4px; border: 1px solid rgba(226,232,240,0.5); backdrop-filter: blur(8px); }
    .msg-enter { animation: msgSlide 0.3s ease-out; }
    @keyframes msgSlide { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endpush

@section('content')
<!-- Back Button -->
<div class="mb-4">
    <a href="{{ route('admin.chats.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-primary transition font-semibold bg-white/50 hover:bg-white px-4 py-2 rounded-xl border border-slate-200/50">
        <i class="fas fa-arrow-left text-xs"></i> Kembali
    </a>
</div>

<div class="chat-box flex flex-col glass-card rounded-3xl overflow-hidden">
    <!-- Header -->
    <div class="px-7 py-5 border-b border-slate-100/60 flex items-center gap-3.5 bg-gradient-to-r from-white/80 to-indigo-50/30">
        <div class="w-11 h-11 bg-gradient-to-br from-primary/10 to-purple-100 rounded-2xl flex items-center justify-center text-primary font-extrabold text-sm border border-primary/10 shadow-sm">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div>
            <h3 class="text-[13px] font-extrabold text-slate-800">{{ $user->name }}</h3>
            <p class="text-[11px] text-slate-400 font-medium">{{ $user->email }}</p>
        </div>
        <div class="ml-auto">
            <button onclick="fetchMessages()" class="w-9 h-9 rounded-xl bg-slate-50/80 hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-primary transition-all hover:shadow-sm" title="Refresh">
                <i class="fas fa-arrows-rotate text-xs"></i>
            </button>
        </div>
    </div>

    <!-- Messages -->
    <div class="flex-1 chat-scroll p-6 space-y-1" id="chatMessages" style="background: linear-gradient(180deg, #f8faff 0%, #f0f4ff 50%, #faf5ff 100%)">
        @if($messages->isEmpty())
            <div class="flex flex-col items-center justify-center h-full text-center" id="emptyState">
                <div class="w-16 h-16 bg-white/80 rounded-3xl flex items-center justify-center mb-4 border border-slate-100/50 shadow-sm">
                    <i class="fas fa-comments text-2xl text-slate-300"></i>
                </div>
                <p class="text-xs text-slate-400 font-medium">Belum ada pesan dari {{ $user->name }}</p>
            </div>
        @else
            @php $lastDate = null; @endphp
            @foreach($messages as $msg)
                @if($lastDate !== $msg->created_at->format('d M Y'))
                    @php $lastDate = $msg->created_at->format('d M Y'); @endphp
                    <div class="flex justify-center my-4">
                        <span class="text-[10px] text-slate-400 bg-white/80 backdrop-blur-sm px-4 py-1.5 rounded-full font-bold border border-slate-100/50 shadow-sm">{{ $msg->created_at->format('d M Y') }}</span>
                    </div>
                @endif
                <div class="flex {{ $msg->sender_type === 'admin' ? 'justify-end' : 'justify-start' }} msg-enter">
                    @if($msg->sender_type === 'user')
                        <div class="w-7 h-7 bg-white rounded-xl flex items-center justify-center text-slate-400 shrink-0 mr-2 mt-1 text-[10px] font-bold border border-slate-100/50 shadow-sm">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="max-w-[70%]">
                        <div class="{{ $msg->sender_type === 'admin' ? 'msg-admin-bubble shadow-lg shadow-primary/15' : 'msg-user-bubble shadow-sm' }} px-4 py-2.5 text-[13px] leading-relaxed">
                            {{ $msg->message }}
                        </div>
                        <p class="text-[10px] text-slate-300 mt-1 font-medium {{ $msg->sender_type === 'admin' ? 'text-right' : 'text-left' }}">
                            {{ $msg->created_at->format('H:i') }}
                        </p>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Input -->
    <div class="px-6 py-5 border-t border-slate-100/60 bg-white/80 backdrop-blur-sm">
        <form action="{{ route('admin.chats.store', $user) }}" method="POST" id="chatForm" class="flex items-end gap-3">
            @csrf
            <div class="flex-1">
                <textarea name="message" id="messageInput" rows="1"
                    class="w-full bg-slate-50/80 rounded-2xl px-5 py-3 text-sm text-slate-700 placeholder-slate-400 border border-slate-200/60 focus:ring-4 focus:ring-primary/10 focus:border-primary/30 transition resize-none outline-none font-medium"
                    placeholder="Ketik balasan..." maxlength="1000"
                    style="min-height: 46px; max-height: 120px;"
                    onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();document.getElementById('chatForm').submit()}"
                    oninput="this.style.height='auto';this.style.height=Math.min(this.scrollHeight,120)+'px'"
                    required></textarea>
            </div>
            <button type="submit" class="h-[46px] px-6 bg-gradient-to-r from-primary to-purple-600 hover:shadow-lg hover:shadow-primary/25 hover:-translate-y-0.5 rounded-2xl text-white text-sm font-bold transition-all flex items-center gap-2.5">
                <i class="fas fa-paper-plane text-xs"></i> Kirim
            </button>
        </form>
        @error('message')
            <p class="text-[11px] text-red-500 mt-1.5 font-medium">{{ $message }}</p>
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
                        html += `<div class="flex justify-center my-4">
                            <span class="text-[10px] text-slate-400 bg-white/80 backdrop-blur-sm px-4 py-1.5 rounded-full font-bold border border-slate-100/50 shadow-sm">${msg.date}</span>
                        </div>`;
                    }

                    const isAdmin = msg.sender_type === 'admin';
                    const avatarHtml = !isAdmin ? `<div class="w-7 h-7 bg-white rounded-xl flex items-center justify-center text-slate-400 shrink-0 mr-2 mt-1 text-[10px] font-bold border border-slate-100/50 shadow-sm">${userName}</div>` : '';

                    html += `<div class="flex ${isAdmin ? 'justify-end' : 'justify-start'} msg-enter">
                        ${avatarHtml}
                        <div class="max-w-[70%]">
                            <div class="${isAdmin ? 'msg-admin-bubble shadow-lg shadow-primary/15' : 'msg-user-bubble shadow-sm'} px-4 py-2.5 text-[13px] leading-relaxed">${msg.message}</div>
                            <p class="text-[10px] text-slate-300 mt-1 font-medium ${isAdmin ? 'text-right' : 'text-left'}">${msg.time}</p>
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
