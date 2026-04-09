<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Saya') - WellBooks Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                        'jakarta': ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        'primary': '#E23E32',
                        'primary-dark': '#C62828',
                        'primary-light': '#ef5350',
                        'sidebar': '#0f172a',
                        'sidebar-hover': '#1e293b',
                        'sidebar-active': '#334155',
                        'accent': '#f59e0b',
                        'surface': '#fff8f0',
                    }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        body { background: linear-gradient(135deg, #fff8f0 0%, #fffbf5 50%, #fff5f5 100%); -webkit-font-smoothing: antialiased; }

        /* Sidebar */
        .sidebar-link { color: #94a3b8; transition: all 0.2s cubic-bezier(.4,0,.2,1); position: relative; }
        .sidebar-link.active {
            background: linear-gradient(135deg, #E23E32, #C62828);
            color: white;
            box-shadow: 0 8px 25px -5px rgba(226, 62, 50, 0.4);
        }
        .sidebar-link:hover:not(.active) {
            background: rgba(226, 62, 50, 0.08);
            color: #e2e8f0;
            transform: translateX(4px);
        }
        .sidebar-section { color: #475569; font-size: 10px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; }

        /* Glass Card */
        .glass-card {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.8);
        }
        .hover-lift { transition: all 0.3s cubic-bezier(.4,0,.2,1); }
        .hover-lift:hover { transform: translateY(-2px); box-shadow: 0 20px 40px -12px rgba(226, 62, 50, 0.15); }

        /* Sidebar glow */
        .sidebar-glow {
            background: radial-gradient(ellipse at top left, rgba(226, 62, 50, 0.1) 0%, transparent 60%),
                        radial-gradient(ellipse at bottom right, rgba(198, 40, 40, 0.08) 0%, transparent 60%);
        }

        .btn-primary { background: linear-gradient(135deg, #E23E32, #C62828); transition: all 0.3s ease; }
        .btn-primary:hover { box-shadow: 0 6px 20px rgba(226,62,50,0.3); transform: translateY(-1px); }
        .content-fade { animation: fadeUp 0.35s ease-out; }
        .badge-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        .flash-msg { animation: slideDown 0.4s cubic-bezier(.4,0,.2,1); }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-16px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .7; } }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(180deg, #fecaca, #fda4af); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: linear-gradient(180deg, #fca5a5, #fb7185); }

        /* Mobile sidebar */
        .sidebar-overlay { display: none; }
        .sidebar-overlay.active { display: block; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen">
    <div class="flex min-h-screen">
        <!-- Mobile Overlay -->
        <div class="sidebar-overlay fixed inset-0 bg-black/50 backdrop-blur-sm z-40 lg:hidden" id="sidebarOverlay" onclick="toggleSidebar()"></div>

        <!-- Sidebar -->
        <aside class="w-[270px] bg-sidebar flex-shrink-0 fixed h-full z-50 flex flex-col transition-transform duration-300 lg:translate-x-0 -translate-x-full" id="sidebar">
            <div class="absolute inset-0 sidebar-glow pointer-events-none"></div>

            <!-- Logo -->
            <div class="relative px-6 py-6 flex items-center gap-3.5">
                <div class="w-10 h-10 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center shadow-lg shadow-primary/30 ring-2 ring-primary/20">
                    <i class="fas fa-book-open text-white text-sm"></i>
                </div>
                <div>
                    <span class="text-[16px] font-extrabold text-white leading-none tracking-tight">WellBooks</span>
                    <span class="block text-[10px] text-red-300/60 font-semibold tracking-[0.2em] mt-0.5">LIBRARY</span>
                </div>
            </div>

            <!-- User Card -->
            <div class="relative mx-3 mb-5 px-4 py-3.5 bg-white/[0.04] rounded-2xl border border-white/[0.06]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center text-white font-bold text-sm shadow-lg shadow-primary/30 ring-2 ring-primary/20">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-400/50 truncate font-medium">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="relative flex-1 px-3 py-1 space-y-0.5 overflow-y-auto">
                <p class="sidebar-section px-4 pt-4 pb-2.5">Menu</p>

                <a href="{{ route('user.dashboard') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-semibold {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('user.dashboard') ? 'bg-white/20' : 'bg-white/5' }}">
                        <i class="fas fa-chart-pie text-[12px]"></i>
                    </div>
                    Dashboard
                </a>

                <a href="{{ route('user.orders') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-semibold {{ request()->routeIs('user.orders*') ? 'active' : '' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('user.orders*') ? 'bg-white/20' : 'bg-white/5' }}">
                        <i class="fas fa-shopping-bag text-[12px]"></i>
                    </div>
                    Pesanan Saya
                </a>

                @php
                    $cartCount = \App\Models\Cart::where('user_id', auth()->id())->first()?->items()->sum('quantity') ?? 0;
                @endphp
                <a href="{{ route('cart.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-semibold {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('cart.*') ? 'bg-white/20' : 'bg-white/5' }}">
                        <i class="fas fa-bag-shopping text-[12px]"></i>
                    </div>
                    Keranjang
                    @if($cartCount > 0)
                        <span class="ml-auto bg-gradient-to-r from-amber-400 to-orange-500 text-white text-[9px] min-w-[20px] h-[20px] px-1.5 rounded-full flex items-center justify-center font-bold shadow-lg shadow-amber-500/30 badge-pulse">{{ $cartCount }}</span>
                    @endif
                </a>

                @php
                    $unreadChatCount = \App\Models\ChatMessage::where('user_id', auth()->id())->where('sender_type', 'admin')->where('is_read', false)->count();
                @endphp

                <p class="sidebar-section px-4 pt-6 pb-2.5">Komunikasi</p>

                <a href="{{ route('user.chat') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-semibold {{ request()->routeIs('user.chat*') ? 'active' : '' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('user.chat*') ? 'bg-white/20' : 'bg-white/5' }}">
                        <i class="fas fa-comments text-[12px]"></i>
                    </div>
                    Chat Admin
                    @if($unreadChatCount > 0)
                        <span class="ml-auto bg-gradient-to-r from-emerald-400 to-teal-500 text-white text-[9px] min-w-[20px] h-[20px] px-1.5 rounded-full flex items-center justify-center font-bold shadow-lg shadow-emerald-500/30 badge-pulse">{{ $unreadChatCount }}</span>
                    @endif
                </a>

                <p class="sidebar-section px-4 pt-6 pb-2.5">Akun</p>

                <a href="{{ route('user.profile') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-semibold {{ request()->routeIs('user.profile') ? 'active' : '' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('user.profile') ? 'bg-white/20' : 'bg-white/5' }}">
                        <i class="fas fa-user text-[12px]"></i>
                    </div>
                    Profil Saya
                </a>

                <a href="{{ route('shop.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-semibold">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-white/5">
                        <i class="fas fa-store text-[12px]"></i>
                    </div>
                    Belanja
                </a>
            </nav>

            <!-- Bottom Section -->
            <div class="relative px-3 pb-5 space-y-1 border-t border-white/5 pt-4 mt-1">
                <a href="{{ url('/') }}" class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-semibold" target="_blank">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-white/5">
                        <i class="fas fa-globe text-[12px]"></i>
                    </div>
                    Lihat Website
                </a>
                <form action="{{ route('logout') }}" method="POST" id="logoutForm">
                    @csrf
                    <button type="button" onclick="document.getElementById('logoutModal').classList.remove('hidden')"
                            class="sidebar-link w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-semibold text-left hover:!bg-red-500/10 hover:!text-red-400">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-white/5">
                            <i class="fas fa-sign-out-alt text-[12px]"></i>
                        </div>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 lg:ml-[270px] min-h-screen">
            <!-- Top Bar -->
            <header class="glass-card border-b border-white/50 px-6 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-20">
                <div class="flex items-center gap-4">
                    <button onclick="toggleSidebar()" class="lg:hidden w-10 h-10 rounded-xl bg-white/80 border border-slate-200/50 flex items-center justify-center text-slate-500 hover:text-primary transition">
                        <i class="fas fa-bars text-sm"></i>
                    </button>
                    <div>
                        <h1 class="text-lg font-extrabold text-slate-800 tracking-tight">@yield('title', 'Dashboard')</h1>
                        <p class="text-[11px] text-slate-400 mt-0.5 font-medium">@yield('subtitle', 'Selamat datang kembali, ' . auth()->user()->name)</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('shop.index') }}" class="w-10 h-10 rounded-xl bg-white/80 border border-slate-200/50 flex items-center justify-center text-slate-500 hover:text-primary transition" title="Toko">
                        <i class="fas fa-store text-xs"></i>
                    </a>
                    <a href="{{ route('cart.index') }}" class="w-10 h-10 rounded-xl bg-white/80 border border-slate-200/50 flex items-center justify-center text-slate-500 hover:text-primary transition relative" title="Keranjang">
                        <i class="fas fa-bag-shopping text-xs"></i>
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-gradient-to-r from-primary to-primary-dark text-white text-[8px] w-[18px] h-[18px] rounded-full flex items-center justify-center font-bold shadow-lg shadow-primary/30">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <div class="flex items-center gap-3 pl-4 border-l border-slate-200/50">
                        <div class="text-right hidden sm:block">
                            <p class="text-[13px] font-bold text-slate-700">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-slate-400 font-medium">Member</p>
                        </div>
                        <a href="{{ route('user.profile') }}">
                            <div class="w-10 h-10 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center text-white text-sm font-bold shadow-lg shadow-primary/20 ring-2 ring-primary/20">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        </a>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-6 lg:p-8 content-fade">
                {{-- Flash Messages --}}
                @if(session('success'))
                <div class="mb-6 bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200/60 text-emerald-700 px-5 py-4 rounded-2xl flex items-center gap-3 flash-msg shadow-sm shadow-emerald-100" id="flash-success">
                    <div class="w-10 h-10 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-xl flex items-center justify-center shrink-0 shadow-lg shadow-emerald-500/20">
                        <i class="fas fa-check text-white text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-emerald-800">Berhasil!</p>
                        <p class="text-[12px] text-emerald-600 mt-0.5">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-300 hover:text-emerald-500 transition p-1"><i class="fas fa-xmark"></i></button>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-6 bg-gradient-to-r from-red-50 to-rose-50 border border-red-200/60 text-red-700 px-5 py-4 rounded-2xl flex items-center gap-3 flash-msg shadow-sm shadow-red-100" id="flash-error">
                    <div class="w-10 h-10 bg-gradient-to-br from-red-400 to-rose-500 rounded-xl flex items-center justify-center shrink-0 shadow-lg shadow-red-500/20">
                        <i class="fas fa-exclamation text-white text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-red-800">Gagal!</p>
                        <p class="text-[12px] text-red-600 mt-0.5">{{ session('error') }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-red-300 hover:text-red-500 transition p-1"><i class="fas fa-xmark"></i></button>
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('active');
        }

        setTimeout(() => {
            ['flash-success', 'flash-error'].forEach(id => {
                const el = document.getElementById(id);
                if (el) { el.style.opacity = '0'; el.style.transition = 'opacity 0.3s'; setTimeout(() => el.remove(), 300); }
            });
        }, 4000);
    </script>
    <!-- Logout Confirmation Modal -->
    <div id="logoutModal" class="hidden fixed inset-0 z-[99] flex items-center justify-center">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="document.getElementById('logoutModal').classList.add('hidden')"></div>
        <div class="relative bg-white rounded-3xl p-8 w-[380px] shadow-2xl mx-4" style="animation: fadeUp 0.25s cubic-bezier(.4,0,.2,1)">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-red-100 to-rose-50 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg shadow-red-100">
                    <i class="fas fa-sign-out-alt text-xl text-red-500"></i>
                </div>
                <h3 class="text-lg font-extrabold text-slate-800 mb-1.5">Yakin ingin keluar?</h3>
                <p class="text-sm text-slate-400">Anda akan keluar dari akun WellBooks</p>
            </div>
            <div class="flex gap-3 mt-7">
                <button onclick="document.getElementById('logoutModal').classList.add('hidden')" class="flex-1 px-5 py-3 rounded-xl text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Batal</button>
                <button onclick="document.getElementById('logoutForm').submit()" class="flex-1 px-5 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-red-500 to-rose-600 hover:shadow-lg hover:shadow-red-500/25 transition-all">Ya, Keluar</button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
