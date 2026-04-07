<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Saya') - WellBooks Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700&display=swap" rel="stylesheet" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 'poppins': ['Poppins', 'sans-serif'] },
                    colors: { 'primary': '#E23E32', 'primary-dark': '#C62828' }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .sidebar-link.active { background-color: #E23E32; color: white; }
        .sidebar-link:hover:not(.active) { background-color: #f3f4f6; }
        .btn-primary { background: linear-gradient(135deg, #E23E32, #C62828); transition: all 0.3s ease; }
        .btn-primary:hover { background: linear-gradient(135deg, #C62828, #a01f1f); transform: translateY(-2px); box-shadow: 0 8px 25px rgba(226, 62, 50, 0.35); }
        .btn-outline { border: 2px solid #E23E32; color: #E23E32; transition: all 0.3s ease; }
        .btn-outline:hover { background: #E23E32; color: white; transform: translateY(-2px); }
        .text-gradient { background: linear-gradient(135deg, #E23E32, #ff6b5a); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-lg flex-shrink-0 fixed h-full z-30 transition-transform duration-300" id="sidebar">
            <div class="p-5 border-b border-gray-100">
                <a href="{{ url('/') }}" class="flex items-center gap-2">
                    <img src="{{ asset('images/logo.svg') }}" alt="WellBooks" class="h-9 w-auto">
                    <span class="text-lg font-bold text-gray-900 leading-tight">WellBooks</span>
                </a>
            </div>

            <!-- User Info -->
            <div class="p-5 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center text-white font-bold text-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-400">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>

            <nav class="p-4 space-y-1">
                <p class="px-4 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Menu Utama</p>

                <a href="{{ route('user.dashboard') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-gray-700 transition {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home w-5 text-center"></i> Dashboard
                </a>

                <a href="{{ route('user.orders') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-gray-700 transition {{ request()->routeIs('user.orders*') ? 'active' : '' }}">
                    <i class="fas fa-box w-5 text-center"></i> Pesanan Saya
                </a>

                <a href="{{ route('cart.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-gray-700 transition {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart w-5 text-center"></i> Keranjang
                    @php
                        $cartCount = \App\Models\Cart::where('user_id', auth()->id())->first()?->items()->sum('quantity') ?? 0;
                    @endphp
                    @if($cartCount > 0)
                        <span class="ml-auto bg-primary text-white text-[10px] w-5 h-5 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>

                <p class="px-4 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-4">Akun</p>

                <a href="{{ route('user.profile') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-gray-700 transition {{ request()->routeIs('user.profile') ? 'active' : '' }}">
                    <i class="fas fa-user-edit w-5 text-center"></i> Profil Saya
                </a>

                <hr class="my-3 border-gray-100">

                <a href="{{ route('shop.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-gray-700 transition">
                    <i class="fas fa-store w-5 text-center"></i> Belanja
                </a>

                <a href="{{ url('/') }}" class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-gray-700 transition">
                    <i class="fas fa-globe w-5 text-center"></i> Lihat Website
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-link w-full flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-gray-700 transition text-left hover:bg-red-50 hover:text-red-600">
                        <i class="fas fa-sign-out-alt w-5 text-center"></i> Keluar
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <button class="lg:hidden text-gray-600 hover:text-primary" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h1 class="text-lg font-semibold text-gray-900">@yield('title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('cart.index') }}" class="relative text-gray-500 hover:text-primary transition">
                        <i class="fas fa-shopping-bag text-lg"></i>
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-primary text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-600 hidden sm:inline">{{ auth()->user()->name }}</span>
                        <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-sm font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-6">
                {{-- Flash Messages --}}
                @if(session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2" id="flash-success">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-green-500 hover:text-green-700"><i class="fas fa-times"></i></button>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center gap-2" id="flash-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-red-500 hover:text-red-700"><i class="fas fa-times"></i></button>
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
                if (el) el.style.display = 'none';
            });
        }, 5000);
    </script>
    @stack('scripts')
</body>
</html>
