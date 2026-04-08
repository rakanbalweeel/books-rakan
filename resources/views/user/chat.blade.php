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
    .chat-messages::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
    .msg-user { background: #E23E32; color: white; border-radius: 20px 20px 4px 20px; }
    .msg-admin { background: #f3f4f6; color: #1f2937; border-radius: 20px 20px 20px 4px; }
    .typing-dots span { animation: blink 1.4s infinite both; }
    .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
    .typing-dots span:nth-child(3) { animation-delay: 0.4s; }
    @keyframes blink { 0%, 80%, 100% { opacity: 0.3; } 40% { opacity: 1; } }
    .msg-enter { animation: msgSlide 0.3s ease-out; }
    @keyframes msgSlide { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endpush

@section('content')
<div class="chat-container flex flex-col bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <!-- Chat Header -->
    <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-4 bg-white">
        <div class="w-11 h-11 bg-primary rounded-full flex items-center justify-center text-white shrink-0">
            <i class="fas fa-headset text-sm"></i>
        </div>
        <div class="min-w-0">
            <h3 class="text-sm font-semibold text-gray-900">Admin WellBooks</h3>
            <div class="flex items-center gap-1.5">
                <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>
                <span class="text-xs text-gray-400">Online &middot; Siap membantu Anda</span>
            </div>
        </div>
        <div class="ml-auto">
            <button onclick="fetchMessages()" class="w-9 h-9 rounded-full bg-gray-50 hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition" title="Refresh">
                <i class="fas fa-arrows-rotate text-xs"></i>
            </button>
        </div>
    </div>

    <!-- Chat Messages -->
    <div class="flex-1 chat-messages p-6 space-y-1" id="chatMessages">
        @if($messages->isEmpty())
            <div class="flex flex-col items-center justify-center h-full text-center" id="emptyState">
                <div class="w-20 h-20 bg-primary/5 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-comments text-3xl text-primary/30"></i>
                </div>
                <h4 class="text-sm font-semibold text-gray-900 mb-1">Mulai Percakapan</h4>
                <p class="text-xs text-gray-400 max-w-[240px]">Ada pertanyaan tentang pesanan atau buku? Kirim pesan ke admin kami!</p>
            </div>
        @else
            @php $lastDate = null; @endphp
            @foreach($messages as $msg)
                @if($lastDate !== $msg->created_at->format('d M Y'))
                    @php $lastDate = $msg->created_at->format('d M Y'); @endphp
                    <div class="flex justify-center my-4">
                        <span class="text-[10px] text-gray-400 bg-gray-50 px-3 py-1 rounded-full font-medium">{{ $msg->created_at->format('d M Y') }}</span>
                    </div>
                @endif
                <div class="flex {{ $msg->sender_type === 'user' ? 'justify-end' : 'justify-start' }} msg-enter">
                    @if($msg->sender_type === 'admin')
                        <div class="w-7 h-7 bg-primary rounded-full flex items-center justify-center text-white shrink-0 mr-2 mt-1">
                            <i class="fas fa-headset text-[10px]"></i>
                        </div>
                    @endif
                    <div class="max-w-[70%]">
                        <div class="{{ $msg->sender_type === 'user' ? 'msg-user' : 'msg-admin' }} px-4 py-2.5 text-[13px] leading-relaxed">
                            {{ $msg->message }}
                        </div>
                        <p class="text-[10px] text-gray-300 mt-1 {{ $msg->sender_type === 'user' ? 'text-right' : 'text-left' }}">
                            {{ $msg->created_at->format('H:i') }}
                            @if($msg->sender_type === 'user')
                                @if($msg->is_read)
                                    <i class="fas fa-check-double text-blue-400 ml-0.5"></i>
                                @else
                                    <i class="fas fa-check text-gray-300 ml-0.5"></i>
                                @endif
                            @endif
                        </p>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Chat Input -->
    <div class="px-6 py-4 border-t border-gray-100 bg-white">
        <form action="{{ route('user.chat.store') }}" method="POST" id="chatForm" class="flex items-end gap-3">
            @csrf
            <div class="flex-1 relative">
                <textarea name="message" id="messageInput" rows="1"
                    class="w-full bg-[#f5f5f7] rounded-2xl px-4 py-3 text-[13px] text-gray-700 placeholder-gray-400 border-0 focus:ring-2 focus:ring-primary/20 focus:bg-white transition resize-none outline-none"
                    placeholder="Ketik pesan..." maxlength="1000"
                    style="min-height: 44px; max-height: 120px;"
                    onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();document.getElementById('chatForm').submit()}"
                    oninput="this.style.height='auto';this.style.height=Math.min(this.scrollHeight,120)+'px'"
                    required></textarea>
            </div>
            <button type="submit" class="w-11 h-11 bg-primary hover:bg-primary-dark rounded-full flex items-center justify-center text-white transition shrink-0 shadow-lg shadow-primary/20">
                <i class="fas fa-paper-plane text-xs"></i>
            </button>
        </form>
        @error('message')
            <p class="text-xs text-red-500 mt-1 ml-1">{{ $message }}</p>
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
                            <span class="text-[10px] text-gray-400 bg-gray-50 px-3 py-1 rounded-full font-medium">${msg.date}</span>
                        </div>`;
                    }

                    const isUser = msg.sender_type === 'user';
                    const avatarHtml = !isUser ? `<div class="w-7 h-7 bg-primary rounded-full flex items-center justify-center text-white shrink-0 mr-2 mt-1">
                        <i class="fas fa-headset text-[10px]"></i>
                    </div>` : '';

                    html += `<div class="flex ${isUser ? 'justify-end' : 'justify-start'} msg-enter">
                        ${avatarHtml}
                        <div class="max-w-[70%]">
                            <div class="${isUser ? 'msg-user' : 'msg-admin'} px-4 py-2.5 text-[13px] leading-relaxed">${msg.message}</div>
                            <p class="text-[10px] text-gray-300 mt-1 ${isUser ? 'text-right' : 'text-left'}">${msg.time}</p>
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
