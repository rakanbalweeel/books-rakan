@extends('layouts.user')

@section('title', 'Chat dengan Admin')

@push('styles')
<style>
    .chat-container {
        height: calc(100vh - 260px);
        min-height: 400px;
    }
    .chat-messages {
        overflow-y: auto;
        scroll-behavior: smooth;
    }
    .chat-messages::-webkit-scrollbar { width: 4px; }
    .chat-messages::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .msg-user { background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; border-radius: 20px 20px 4px 20px; }
    .msg-admin { background: rgba(255,255,255,0.9); backdrop-filter: blur(10px); color: #1e293b; border-radius: 20px 20px 20px 4px; border: 1px solid rgba(255,255,255,0.6); box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
    .typing-dots span { animation: blink 1.4s infinite both; }
    .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
    .typing-dots span:nth-child(3) { animation-delay: 0.4s; }
    @keyframes blink { 0%, 80%, 100% { opacity: 0.3; } 40% { opacity: 1; } }
    .msg-enter { animation: msgSlide 0.3s ease-out; }
    @keyframes msgSlide { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endpush

@section('content')
<div class="chat-container flex flex-col glass-card rounded-3xl overflow-hidden">
    <!-- Chat Header -->
    <div class="px-6 py-4 border-b border-white/40 flex items-center gap-4 bg-white/60 backdrop-blur-lg">
        <div class="w-11 h-11 bg-gradient-to-br from-primary to-purple-600 rounded-2xl flex items-center justify-center text-white shrink-0 shadow-lg shadow-primary/20">
            <i class="fas fa-headset text-sm"></i>
        </div>
        <div class="min-w-0">
            <h3 class="text-sm font-bold text-slate-800">Admin WellBooks</h3>
            <div class="flex items-center gap-1.5">
                <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                <span class="text-xs text-slate-400 font-medium">Online &middot; Siap membantu Anda</span>
            </div>
        </div>
        <div class="ml-auto">
            <button onclick="fetchMessages()" class="w-9 h-9 rounded-xl bg-slate-50/80 hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-primary transition" title="Refresh">
                <i class="fas fa-arrows-rotate text-xs"></i>
            </button>
        </div>
    </div>

    <!-- Chat Messages -->
    <div class="flex-1 chat-messages p-6 space-y-1" id="chatMessages" style="background: linear-gradient(180deg, #f8faff 0%, #faf8ff 100%)">
        @if($messages->isEmpty())
            <div class="flex flex-col items-center justify-center h-full text-center" id="emptyState">
                <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-purple-500/10 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fas fa-comments text-3xl text-primary/40"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-800 mb-1">Mulai Percakapan</h4>
                <p class="text-xs text-slate-400 max-w-[240px] font-medium">Ada pertanyaan tentang pesanan atau buku? Kirim pesan ke admin kami!</p>
            </div>
        @else
            @php $lastDate = null; @endphp
            @foreach($messages as $msg)
                @if($lastDate !== $msg->created_at->format('d M Y'))
                    @php $lastDate = $msg->created_at->format('d M Y'); @endphp
                    <div class="flex justify-center my-4">
                        <span class="text-[10px] text-slate-400 bg-white/80 backdrop-blur-sm px-3 py-1 rounded-full font-bold shadow-sm">{{ $msg->created_at->format('d M Y') }}</span>
                    </div>
                @endif
                <div class="flex {{ $msg->sender_type === 'user' ? 'justify-end' : 'justify-start' }} msg-enter">
                    @if($msg->sender_type === 'admin')
                        <div class="w-7 h-7 bg-gradient-to-br from-primary to-purple-600 rounded-xl flex items-center justify-center text-white shrink-0 mr-2 mt-1 shadow-sm shadow-primary/20">
                            <i class="fas fa-headset text-[10px]"></i>
                        </div>
                    @endif
                    <div class="max-w-[70%]">
                        <div class="{{ $msg->sender_type === 'user' ? 'msg-user' : 'msg-admin' }} px-4 py-2.5 text-[13px] leading-relaxed font-medium">
                            {{ $msg->message }}
                        </div>
                        <p class="text-[10px] text-slate-300 mt-1 font-medium {{ $msg->sender_type === 'user' ? 'text-right' : 'text-left' }}">
                            {{ $msg->created_at->format('H:i') }}
                            @if($msg->sender_type === 'user')
                                @if($msg->is_read)
                                    <i class="fas fa-check-double text-blue-400 ml-0.5"></i>
                                @else
                                    <i class="fas fa-check text-slate-300 ml-0.5"></i>
                                @endif
                            @endif
                        </p>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Chat Input -->
    <div class="px-6 py-4 border-t border-white/40 bg-white/60 backdrop-blur-lg">
        <form action="{{ route('user.chat.store') }}" method="POST" id="chatForm" class="flex items-end gap-3">
            @csrf
            <div class="flex-1 relative">
                <textarea name="message" id="messageInput" rows="1"
                    class="w-full bg-white/70 backdrop-blur-sm rounded-2xl px-4 py-3 text-[13px] text-slate-700 placeholder-slate-400 border border-slate-200/40 focus:ring-4 focus:ring-primary/10 focus:border-primary/30 focus:bg-white transition resize-none outline-none font-medium"
                    placeholder="Ketik pesan..." maxlength="1000"
                    style="min-height: 44px; max-height: 120px;"
                    onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();document.getElementById('chatForm').submit()}"
                    oninput="this.style.height='auto';this.style.height=Math.min(this.scrollHeight,120)+'px'"
                    required></textarea>
            </div>
            <button type="submit" class="w-11 h-11 bg-gradient-to-br from-primary to-purple-600 hover:shadow-xl hover:shadow-primary/30 rounded-xl flex items-center justify-center text-white transition-all shrink-0 hover:-translate-y-0.5">
                <i class="fas fa-paper-plane text-xs"></i>
            </button>
        </form>
        @error('message')
            <p class="text-xs text-red-500 mt-1 ml-1 font-medium">{{ $message }}</p>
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

    // Auto-fetch new messages every 5 seconds
    function fetchMessages() {
        fetch('{{ route("user.chat.fetch") }}')
            .then(r => r.json())
            .then(messages => {
                if (!messages.length) return;

                const emptyState = document.getElementById('emptyState');
                if (emptyState) emptyState.remove();

                let html = '';
                let lastDate = null;

                messages.forEach(msg => {
                    if (lastDate !== msg.date) {
                        lastDate = msg.date;
                        html += `<div class="flex justify-center my-4">
                            <span class="text-[10px] text-slate-400 bg-white/80 backdrop-blur-sm px-3 py-1 rounded-full font-bold shadow-sm">${msg.date}</span>
                        </div>`;
                    }

                    const isUser = msg.sender_type === 'user';
                    const avatarHtml = !isUser ? `<div class="w-7 h-7 bg-gradient-to-br from-primary to-purple-600 rounded-xl flex items-center justify-center text-white shrink-0 mr-2 mt-1 shadow-sm shadow-primary/20">
                        <i class="fas fa-headset text-[10px]"></i>
                    </div>` : '';

                    html += `<div class="flex ${isUser ? 'justify-end' : 'justify-start'} msg-enter">
                        ${avatarHtml}
                        <div class="max-w-[70%]">
                            <div class="${isUser ? 'msg-user' : 'msg-admin'} px-4 py-2.5 text-[13px] leading-relaxed font-medium">${msg.message}</div>
                            <p class="text-[10px] text-slate-300 mt-1 font-medium ${isUser ? 'text-right' : 'text-left'}">${msg.time}</p>
                        </div>
                    </div>`;
                });

                chatMessages.innerHTML = html;
                scrollToBottom();
            })
            .catch(() => {});
    }

    setInterval(fetchMessages, 5000);

    // Focus input
    document.getElementById('messageInput').focus();
</script>
@endpush
