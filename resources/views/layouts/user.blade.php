<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Saya') - WellBooks Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&family=playfair-display:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                        'playfair': ['Playfair Display', 'serif'],
                    },
                    colors: {
                        'primary': '#E23E32',
                        'primary-dark': '#C62828',
                        'cream': '#FFF8F0',
                        'dark': '#0f172a',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }
        .sidebar-link { transition: all 0.2s ease; border-radius: 12px; }
        .sidebar-link.active { background: #E23E32; color: white; }
        .sidebar-link.active .link-icon { color: white; }
        .sidebar-link:hover:not(.active) { background: #f8f8f8; }
        .btn-primary { background: #E23E32; transition: all 0.2s ease; }
        .btn-primary:hover { background: #C62828; box-shadow: 0 4px 12px rgba(226,62,50,0.25); }
        .content-fade { animation: fadeUp 0.3s ease-out; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f5f5f7] min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-[260px] bg-white border-r border-gray-100 flex-shrink-0 fixed h-full z-30 flex flex-col" id="sidebar">
            <!-- Logo -->
            <div class="px-6 pt-7 pb-6">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 bg-primary rounded-xl flex items-center justify-center">
                        <i class="fas fa-book-open text-white text-xs"></i>
                    </div>
                    <div>
                        <span class="text-[15px] font-bold text-gray-900 leading-none block tracking-tight">WellBooks</span>
                        <span class="text-[9px] font-medium text-gray-400 tracking-widest uppercase">Library</span>
                    </div>
                </a>
            </div>

            <!-- User Card -->
            <div class="mx-4 mb-6 px-4 py-3.5 bg-[#f8f8f8] rounded-2xl">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center text-white font-semibold text-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-gray-400 truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 px-4 overflow-y-auto">
                <p class="px-3 mb-2 text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Menu</p>

                <div class="space-y-1">
                    <a href="{{ route('user.dashboard') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-[13px] font-medium {{ request()->routeIs('user.dashboard') ? 'active' : 'text-gray-600' }}">
                        <i class="fas fa-grid-2 w-5 text-center text-xs link-icon {{ request()->routeIs('user.dashboard') ? '' : 'text-gray-400' }}"></i>
                        Dashboard
                    </a>

                    <a href="{{ route('user.orders') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-[13px] font-medium {{ request()->routeIs('user.orders*') ? 'active' : 'text-gray-600' }}">
                        <i class="fas fa-box w-5 text-center text-xs link-icon {{ request()->routeIs('user.orders*') ? '' : 'text-gray-400' }}"></i>
                        Pesanan Saya
                    </a>

                    @php
                        $cartCount = \App\Models\Cart::where('user_id', auth()->id())->first()?->items()->sum('quantity') ?? 0;
                    @endphp
                    <a href="{{ route('cart.index') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-[13px] font-medium {{ request()->routeIs('cart.*') ? 'active' : 'text-gray-600' }}">
                        <i class="fas fa-bag-shopping w-5 text-center text-xs link-icon {{ request()->routeIs('cart.*') ? '' : 'text-gray-400' }}"></i>
                        Keranjang
                        @if($cartCount > 0)
                            <span class="ml-auto bg-primary text-white text-[10px] min-w-[20px] h-5 px-1.5 rounded-full flex items-center justify-center font-semibold">{{ $cartCount }}</span>
                        @endif
                    </a>

                    @php
                        $unreadChatCount = \App\Models\ChatMessage::where('user_id', auth()->id())->where('sender_type', 'admin')->where('is_read', false)->count();
                    @endphp
                    <a href="{{ route('user.chat') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-[13px] font-medium {{ request()->routeIs('user.chat*') ? 'active' : 'text-gray-600' }}">
                        <i class="fas fa-comments w-5 text-center text-xs link-icon {{ request()->routeIs('user.chat*') ? '' : 'text-gray-400' }}"></i>
                        Chat Admin
                        @if($unreadChatCount > 0)
                            <span class="ml-auto bg-primary text-white text-[10px] min-w-[20px] h-5 px-1.5 rounded-full flex items-center justify-center font-semibold">{{ $unreadChatCount }}</span>
                        @endif
                    </a>
                </div>

                <p class="px-3 mt-6 mb-2 text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Akun</p>

                <div class="space-y-1">
                    <a href="{{ route('user.profile') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-[13px] font-medium {{ request()->routeIs('user.profile') ? 'active' : 'text-gray-600' }}">
                        <i class="fas fa-user w-5 text-center text-xs link-icon {{ request()->routeIs('user.profile') ? '' : 'text-gray-400' }}"></i>
                        Profil Saya
                    </a>

                    <a href="{{ route('shop.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-[13px] font-medium text-gray-600">
                        <i class="fas fa-store w-5 text-center text-xs text-gray-400"></i>
                        Belanja
                    </a>

                    <a href="{{ url('/') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-[13px] font-medium text-gray-600">
                        <i class="fas fa-globe w-5 text-center text-xs text-gray-400"></i>
                        Lihat Website
                    </a>
                </div>
            </nav>

            <!-- Logout -->
            <div class="p-4 mt-auto">
                <form action="{{ route('logout') }}" method="POST" id="logoutForm">
                    @csrf
                    <button type="button" onclick="document.getElementById('logoutModal').classList.remove('hidden')" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium text-gray-400 hover:text-red-500 hover:bg-red-50 transition">
                        <i class="fas fa-right-from-bracket w-5 text-center text-xs"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-[260px]">
            <!-- Top Bar -->
            <header class="bg-white/70 backdrop-blur-xl border-b border-gray-200/60 px-8 h-16 flex items-center justify-between sticky top-0 z-20">
                <div>
                    <h1 class="text-[15px] font-semibold text-gray-900">@yield('title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('shop.index') }}" class="w-9 h-9 rounded-full bg-[#f5f5f7] hover:bg-gray-200/70 flex items-center justify-center text-gray-500 transition" title="Toko">
                        <i class="fas fa-store text-xs"></i>
                    </a>
                    <a href="{{ route('cart.index') }}" class="w-9 h-9 rounded-full bg-[#f5f5f7] hover:bg-gray-200/70 flex items-center justify-center text-gray-500 transition relative" title="Keranjang">
                        <i class="fas fa-bag-shopping text-xs"></i>
                        @if($cartCount > 0)
                            <span class="absolute -top-0.5 -right-0.5 bg-primary text-white text-[8px] w-4 h-4 rounded-full flex items-center justify-center font-bold">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <div class="w-px h-6 bg-gray-200 mx-1"></div>
                    <a href="{{ route('user.profile') }}" class="flex items-center gap-2.5 pl-2 pr-1 py-1 rounded-full hover:bg-[#f5f5f7] transition">
                        <span class="text-[13px] font-medium text-gray-700 hidden sm:block">{{ auth()->user()->name }}</span>
                        <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-xs font-semibold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </a>
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-8 content-fade">
                {{-- Flash Messages --}}
                @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-3" id="flash-success">
                    <i class="fas fa-check-circle text-emerald-500"></i>
                    <span class="text-sm">{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-emerald-400 hover:text-emerald-600"><i class="fas fa-times text-xs"></i></button>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-100 text-red-700 px-4 py-3 rounded-xl flex items-center gap-3" id="flash-error">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                    <span class="text-sm">{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-red-400 hover:text-red-600"><i class="fas fa-times text-xs"></i></button>
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
        setTimeout(() => {
            ['flash-success', 'flash-error'].forEach(id => {
                const el = document.getElementById(id);
                if (el) { el.style.opacity = '0'; el.style.transition = 'opacity 0.3s'; setTimeout(() => el.remove(), 300); }
            });
        }, 4000);
    </script>
    <!-- Logout Confirmation Modal -->
    <div id="logoutModal" class="hidden fixed inset-0 z-[99] flex items-center justify-center">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="document.getElementById('logoutModal').classList.add('hidden')"></div>
        <div class="relative bg-white rounded-2xl p-6 w-[340px] shadow-2xl mx-4" style="animation: fadeUp 0.2s ease-out">
            <div class="text-center">
                <div class="w-14 h-14 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-right-from-bracket text-xl text-red-500"></i>
                </div>
                <h3 class="text-[15px] font-semibold text-gray-900 mb-1">Yakin ingin keluar?</h3>
                <p class="text-xs text-gray-400">Anda akan keluar dari akun WellBooks</p>
            </div>
            <div class="flex gap-3 mt-6">
                <button onclick="document.getElementById('logoutModal').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-[13px] font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 transition">Batal</button>
                <button onclick="document.getElementById('logoutForm').submit()" class="flex-1 px-4 py-2.5 rounded-xl text-[13px] font-medium text-white bg-red-500 hover:bg-red-600 transition">Ya, Keluar</button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
