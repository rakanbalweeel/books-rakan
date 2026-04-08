<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - WellBooks Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 'inter': ['Inter', 'sans-serif'] },
                    colors: {
                        'primary': '#E23E32',
                        'primary-dark': '#C62828',
                        'sidebar': '#0f172a',
                        'sidebar-hover': '#1e293b',
                        'sidebar-active': '#334155',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-link { color: #94a3b8; transition: all 0.15s ease; }
        .sidebar-link.active { background: linear-gradient(135deg, #E23E32, #C62828); color: white; box-shadow: 0 4px 15px rgba(226, 62, 50, 0.3); }
        .sidebar-link:hover:not(.active) { background-color: #1e293b; color: #e2e8f0; }
        .sidebar-section { color: #475569; font-size: 10px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; }
        .flash-msg { animation: slideDown 0.3s ease-out; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        @stack('styles')
    </style>
</head>
<body class="bg-[#f8fafc] min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-[260px] bg-sidebar flex-shrink-0 fixed h-full z-30 flex flex-col" id="sidebar">
            <!-- Logo -->
            <div class="px-6 py-5 flex items-center gap-3">
                <div class="w-9 h-9 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center shadow-lg shadow-primary/20">
                    <i class="fas fa-book-open text-white text-sm"></i>
                </div>
                <div>
                    <span class="text-[15px] font-bold text-white leading-none">WellBooks</span>
                    <span class="block text-[10px] text-slate-400 font-medium tracking-wider">ADMIN PANEL</span>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-2 space-y-0.5 overflow-y-auto">
                <p class="sidebar-section px-4 pt-3 pb-2">Menu Utama</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-medium {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie w-5 text-center text-[13px]"></i> Dashboard
                </a>
                <a href="{{ route('admin.categories.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-medium {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fas fa-layer-group w-5 text-center text-[13px]"></i> Kategori
                </a>
                <a href="{{ route('admin.books.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-medium {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                    <i class="fas fa-book w-5 text-center text-[13px]"></i> Data Buku
                </a>

                <p class="sidebar-section px-4 pt-5 pb-2">Transaksi</p>

                <a href="{{ route('admin.orders.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-medium {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart w-5 text-center text-[13px]"></i> Pesanan
                </a>
                <a href="{{ route('admin.reports.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-medium {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar w-5 text-center text-[13px]"></i> Laporan
                </a>

                <p class="sidebar-section px-4 pt-5 pb-2">Komunikasi</p>

                <a href="{{ route('admin.contacts.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-medium {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                    <i class="fas fa-envelope w-5 text-center text-[13px]"></i> Pesan Masuk
                    @php $unreadCount = \App\Models\Contact::where('is_read', false)->count(); @endphp
                    @if($unreadCount > 0)
                        <span class="ml-auto bg-amber-500 text-white text-[9px] min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center font-bold">{{ $unreadCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.chats.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-medium {{ request()->routeIs('admin.chats.*') ? 'active' : '' }}">
                    <i class="fas fa-comments w-5 text-center text-[13px]"></i> Chat
                    @php $unreadChatTotal = \App\Models\ChatMessage::where('sender_type', 'user')->where('is_read', false)->count(); @endphp
                    @if($unreadChatTotal > 0)
                        <span class="ml-auto bg-emerald-500 text-white text-[9px] min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center font-bold">{{ $unreadChatTotal }}</span>
                    @endif
                </a>

                <p class="sidebar-section px-4 pt-5 pb-2">Pengguna</p>

                <a href="{{ route('admin.users.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-medium {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users w-5 text-center text-[13px]"></i> Daftar User
                </a>
            </nav>

            <!-- Bottom Section -->
            <div class="px-3 pb-4 space-y-1 border-t border-slate-800 pt-3 mt-1">
                <a href="{{ url('/') }}" class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-medium" target="_blank">
                    <i class="fas fa-globe w-5 text-center text-[12px]"></i> Lihat Website
                </a>
                <form action="{{ route('logout') }}" method="POST" id="logoutForm">
                    @csrf
                    <button type="button" onclick="document.getElementById('logoutModal').classList.remove('hidden')"
                            class="sidebar-link w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-[13px] font-medium text-left hover:!bg-red-500/10 hover:!text-red-400">
                        <i class="fas fa-sign-out-alt w-5 text-center text-[12px]"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-[260px]">
            <!-- Top Bar -->
            <header class="bg-white/80 backdrop-blur-xl border-b border-slate-100 px-7 py-4 flex items-center justify-between sticky top-0 z-20">
                <div>
                    <h1 class="text-[17px] font-bold text-slate-900 tracking-tight">@yield('title', 'Dashboard')</h1>
                    <p class="text-[11px] text-slate-400 mt-0.5">@yield('subtitle', 'Panel administrasi WellBooks Library')</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3 pl-4 border-l border-slate-100">
                        <div class="text-right hidden sm:block">
                            <p class="text-[13px] font-semibold text-slate-700">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-slate-400">Administrator</p>
                        </div>
                        <div class="w-9 h-9 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center text-white text-sm font-bold shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-7">
                {{-- Flash Messages --}}
                @if(session('success'))
                <div class="mb-5 bg-emerald-50 border border-emerald-200/50 text-emerald-700 px-5 py-3.5 rounded-xl flex items-center gap-3 flash-msg" id="flash-success">
                    <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center shrink-0">
                        <i class="fas fa-check text-emerald-600 text-xs"></i>
                    </div>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-emerald-400 hover:text-emerald-600 transition"><i class="fas fa-xmark"></i></button>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-5 bg-red-50 border border-red-200/50 text-red-700 px-5 py-3.5 rounded-xl flex items-center gap-3 flash-msg" id="flash-error">
                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center shrink-0">
                        <i class="fas fa-exclamation text-red-600 text-xs"></i>
                    </div>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-red-400 hover:text-red-600 transition"><i class="fas fa-xmark"></i></button>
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
                if (el) { el.style.transition = 'opacity 0.3s'; el.style.opacity = '0'; setTimeout(() => el.remove(), 300); }
            });
        }, 4000);
    </script>

    <!-- Logout Confirmation Modal -->
    <div id="logoutModal" class="hidden fixed inset-0 z-[99] flex items-center justify-center">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="document.getElementById('logoutModal').classList.add('hidden')"></div>
        <div class="relative bg-white rounded-2xl p-7 w-[360px] shadow-2xl mx-4" style="animation: fadeIn 0.2s ease-out">
            <div class="text-center">
                <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-sign-out-alt text-xl text-red-500"></i>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-1">Yakin ingin keluar?</h3>
                <p class="text-sm text-gray-400">Anda akan keluar dari panel admin</p>
            </div>
            <div class="flex gap-3 mt-6">
                <button onclick="document.getElementById('logoutModal').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 transition">Batal</button>
                <button onclick="document.getElementById('logoutForm').submit()" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-red-500 hover:bg-red-600 transition shadow-lg shadow-red-500/25">Ya, Keluar</button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
