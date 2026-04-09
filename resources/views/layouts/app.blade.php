<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WellBooks') - Perpustakaan Toko Buku Online</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'jakarta': ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        'inter': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'primary': '#E23E32',
                        'primary-dark': '#C62828',
                        'dark': '#0f172a',
                        'cream': '#FFF8F0',
                        'warm': '#FFFBF5',
                    }
                }
            }
        }
    </script>
    <style>
        html { scroll-behavior: smooth; }
        * { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        body { -webkit-font-smoothing: antialiased; }
        .nav-link { position: relative; }
        .nav-link::after { content: ''; position: absolute; bottom: -4px; left: 0; width: 0; height: 2px; background: #E23E32; transition: width 0.3s ease; border-radius: 2px; }
        .nav-link:hover::after { width: 100%; }
        .nav-link:hover { color: #E23E32; }
        .btn-primary { background: linear-gradient(135deg, #E23E32, #C62828); transition: all 0.3s ease; }
        .btn-primary:hover { background: linear-gradient(135deg, #C62828, #a01f1f); transform: translateY(-1px); box-shadow: 0 8px 25px rgba(226, 62, 50, 0.35); }
        .btn-outline { border: 2px solid #E23E32; color: #E23E32; transition: all 0.3s ease; }
        .btn-outline:hover { background: #E23E32; color: white; transform: translateY(-2px); }
        .book-card { transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
        .book-card:hover { transform: translateY(-10px); box-shadow: 0 25px 50px rgba(0,0,0,0.12); }
        .star-rating { color: #FFB800; }
        .text-gradient { background: linear-gradient(135deg, #E23E32, #ff6b5a); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .float-animation { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0) rotate(var(--rotate, 0deg)); } 50% { transform: translateY(-12px) rotate(var(--rotate, 0deg)); } }
        .fade-in { animation: fadeIn 0.6s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
    @stack('styles')
</head>
<body class="antialiased bg-white">

    <!-- Top Bar -->
    <div class="bg-dark text-white py-2.5 text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div class="hidden sm:flex items-center gap-5 text-xs text-gray-400">
                <span><i class="fas fa-phone mr-1.5"></i>(012) 345 6789</span>
                <span><i class="fas fa-envelope mr-1.5"></i>hello@wellbooks.com</span>
            </div>
            <p class="text-center flex-1 sm:flex-none text-xs sm:text-sm">
                <i class="fas fa-gift mr-1.5 text-primary"></i>
                Gratis ongkir pesanan di atas Rp130.000
                <a href="{{ route('shop.index') }}" class="underline font-semibold ml-1.5 hover:text-primary transition">Belanja Sekarang</a>
            </p>
            <div class="hidden sm:flex items-center gap-4 text-xs text-gray-400">
                <a href="#" class="hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-white transition"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-white transition"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <header class="bg-white/95 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-gray-100/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[68px]">
                <a href="/" class="flex items-center gap-2.5 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center shadow-md shadow-primary/20 group-hover:shadow-lg group-hover:shadow-primary/30 transition-all">
                        <i class="fas fa-book-open text-white text-sm"></i>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold text-gray-900 leading-none block tracking-tight">WellBooks</span>
                        <span class="text-[9px] font-medium text-gray-400 tracking-[0.2em] uppercase">Library</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center space-x-8">
                    <a href="/" class="nav-link text-sm font-medium text-gray-700 py-2">Beranda</a>
                    <a href="{{ route('shop.index') }}" class="nav-link text-sm font-medium text-gray-700 py-2">Toko</a>
                    <a href="{{ route('about') }}" class="nav-link text-sm font-medium text-gray-700 py-2">Tentang Kami</a>
                    <a href="{{ route('contact') }}" class="nav-link text-sm font-medium text-gray-700 py-2">Hubungi Kami</a>
                </nav>

                <div class="flex items-center space-x-3">
                    <a href="{{ route('shop.index') }}" class="w-9 h-9 rounded-full bg-gray-50 hover:bg-primary/10 flex items-center justify-center text-gray-600 hover:text-primary transition-all" title="Cari Buku">
                        <i class="fas fa-search text-sm"></i>
                    </a>
                    @auth
                        <div class="relative group">
                            <button class="w-9 h-9 rounded-full bg-gray-50 hover:bg-primary/10 flex items-center justify-center text-gray-600 hover:text-primary transition-all py-2">
                                <i class="far fa-user text-sm"></i>
                            </button>
                            <div class="absolute right-0 top-full w-56 bg-white rounded-xl shadow-2xl border border-gray-100 py-1 hidden group-hover:block z-50">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ Auth::user()->email }}</p>
                                </div>
                                <div class="py-1">
                                    <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition"><i class="fas fa-tachometer-alt w-4 text-gray-400 text-xs"></i>Dashboard</a>
                                    <a href="{{ route('user.orders') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition"><i class="fas fa-box w-4 text-gray-400 text-xs"></i>Pesanan Saya</a>
                                    <a href="{{ route('user.profile') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition"><i class="fas fa-user-edit w-4 text-gray-400 text-xs"></i>Profil Saya</a>
                                </div>
                                @if(Auth::user()->isAdmin())
                                <div class="border-t border-gray-100 py-1">
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition"><i class="fas fa-cog w-4 text-gray-400 text-xs"></i>Panel Admin</a>
                                </div>
                                @endif
                                <div class="border-t border-gray-100 pt-1">
                                    <form action="{{ route('logout') }}" method="POST" id="logoutForm">
                                        @csrf
                                        <button type="button" onclick="document.getElementById('logoutModal').classList.remove('hidden')" class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition"><i class="fas fa-sign-out-alt w-4 text-xs"></i>Keluar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-primary transition px-3 py-2">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="hidden sm:inline-flex btn-primary text-white px-5 py-2 rounded-xl font-semibold text-sm">
                            Daftar
                        </a>
                    @endauth
                    <a href="{{ route('cart.index') }}" class="w-9 h-9 rounded-full bg-gray-50 hover:bg-primary/10 flex items-center justify-center text-gray-600 hover:text-primary transition-all relative" title="Keranjang">
                        <i class="fas fa-shopping-bag text-sm"></i>
                        @auth
                            @php $cartCount = \App\Models\Cart::where('user_id', Auth::id())->first()?->items()->sum('quantity') ?? 0; @endphp
                            @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-primary text-white text-[9px] w-[18px] h-[18px] rounded-full flex items-center justify-center font-bold shadow-sm">{{ $cartCount }}</span>
                            @endif
                        @endauth
                    </a>
                    <button class="lg:hidden w-9 h-9 rounded-full bg-gray-50 hover:bg-primary/10 flex items-center justify-center text-gray-600" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')">
                        <i class="fas fa-bars text-sm"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden lg:hidden pb-6 pt-2 border-t border-gray-100">
                <div class="flex flex-col space-y-1">
                    <a href="/" class="px-3 py-2.5 text-sm font-medium text-gray-700 hover:text-primary hover:bg-gray-50 rounded-lg transition">Beranda</a>
                    <a href="{{ route('shop.index') }}" class="px-3 py-2.5 text-sm font-medium text-gray-700 hover:text-primary hover:bg-gray-50 rounded-lg transition">Toko</a>
                    <a href="{{ route('about') }}" class="px-3 py-2.5 text-sm font-medium text-gray-700 hover:text-primary hover:bg-gray-50 rounded-lg transition">Tentang Kami</a>
                    <a href="{{ route('contact') }}" class="px-3 py-2.5 text-sm font-medium text-gray-700 hover:text-primary hover:bg-gray-50 rounded-lg transition">Hubungi Kami</a>
                    @auth
                        <div class="border-t border-gray-100 my-2"></div>
                        <a href="{{ route('user.dashboard') }}" class="px-3 py-2.5 text-sm font-medium text-gray-700 hover:text-primary hover:bg-gray-50 rounded-lg transition">Dashboard</a>
                        <a href="{{ route('user.orders') }}" class="px-3 py-2.5 text-sm font-medium text-gray-700 hover:text-primary hover:bg-gray-50 rounded-lg transition">Pesanan Saya</a>
                        <a href="{{ route('user.profile') }}" class="px-3 py-2.5 text-sm font-medium text-gray-700 hover:text-primary hover:bg-gray-50 rounded-lg transition">Profil</a>
                        <a href="{{ route('cart.index') }}" class="px-3 py-2.5 text-sm font-medium text-gray-700 hover:text-primary hover:bg-gray-50 rounded-lg transition">Keranjang</a>
                    @else
                        <div class="border-t border-gray-100 my-2"></div>
                        <a href="{{ route('login') }}" class="px-3 py-2.5 text-sm font-medium text-gray-700 hover:text-primary hover:bg-gray-50 rounded-lg transition">Masuk</a>
                        <a href="{{ route('register') }}" class="px-3 py-2.5 text-sm font-medium text-white bg-primary hover:bg-primary-dark rounded-lg transition text-center">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    @if(session('success'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 fade-in">
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3.5 rounded-xl flex items-center gap-3" id="flash-msg">
            <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center shrink-0"><i class="fas fa-check text-sm"></i></div>
            <span class="text-sm">{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="ml-auto text-emerald-400 hover:text-emerald-600"><i class="fas fa-times"></i></button>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 fade-in">
        <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-3.5 rounded-xl flex items-center gap-3" id="flash-msg-err">
            <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center shrink-0"><i class="fas fa-exclamation text-sm"></i></div>
            <span class="text-sm">{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="ml-auto text-red-400 hover:text-red-600"><i class="fas fa-times"></i></button>
        </div>
    </div>
    @endif

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="bg-dark text-gray-400 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-primary/40 to-transparent"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 py-16">
                <!-- Brand -->
                <div>
                    <a href="/" class="flex items-center gap-2.5 mb-5">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center">
                            <i class="fas fa-book-open text-white text-sm"></i>
                        </div>
                        <span class="text-xl font-extrabold text-white tracking-tight">WellBooks</span>
                    </a>
                    <p class="text-sm text-gray-500 leading-relaxed mb-6">Toko buku online terpercaya yang menyediakan berbagai macam buku berkualitas dengan harga terjangkau.</p>
                    <div class="space-y-2.5 text-sm">
                        <p class="flex items-center gap-2.5"><i class="fas fa-map-marker-alt text-primary w-4 text-center"></i>123 Pall Mall, London England</p>
                        <p class="flex items-center gap-2.5"><i class="fas fa-envelope text-primary w-4 text-center"></i>hello@wellbooks.com</p>
                        <p class="flex items-center gap-2.5"><i class="fas fa-phone text-primary w-4 text-center"></i>(012) 345 6789</p>
                    </div>
                </div>

                <!-- Information -->
                <div>
                    <h4 class="text-white font-semibold text-sm mb-5 uppercase tracking-wider">Informasi</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-primary hover:pl-1 transition-all">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-primary hover:pl-1 transition-all">Hubungi Kami</a></li>
                        <li><a href="{{ route('shop.index') }}" class="hover:text-primary hover:pl-1 transition-all">Toko Buku</a></li>
                    </ul>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-white font-semibold text-sm mb-5 uppercase tracking-wider">Tautan Cepat</h4>
                    <ul class="space-y-3 text-sm">
                        @auth
                            <li><a href="{{ route('user.dashboard') }}" class="hover:text-primary hover:pl-1 transition-all">Dashboard</a></li>
                            <li><a href="{{ route('user.orders') }}" class="hover:text-primary hover:pl-1 transition-all">Pesanan Saya</a></li>
                            <li><a href="{{ route('cart.index') }}" class="hover:text-primary hover:pl-1 transition-all">Keranjang Belanja</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-primary hover:pl-1 transition-all">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-primary hover:pl-1 transition-all">Daftar</a></li>
                        @endauth
                        <li><a href="{{ route('shop.index') }}" class="hover:text-primary hover:pl-1 transition-all">Buku Terlaris</a></li>
                    </ul>
                </div>

                <!-- Social -->
                <div>
                    <h4 class="text-white font-semibold text-sm mb-5 uppercase tracking-wider">Ikuti Kami</h4>
                    <p class="text-sm text-gray-500 mb-5">Dapatkan info terbaru tentang buku-buku baru.</p>
                    <div class="flex items-center gap-3 mb-6">
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-primary text-gray-400 hover:text-white rounded-lg flex items-center justify-center transition-all"><i class="fab fa-facebook-f text-sm"></i></a>
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-primary text-gray-400 hover:text-white rounded-lg flex items-center justify-center transition-all"><i class="fab fa-instagram text-sm"></i></a>
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-primary text-gray-400 hover:text-white rounded-lg flex items-center justify-center transition-all"><i class="fab fa-twitter text-sm"></i></a>
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-primary text-gray-400 hover:text-white rounded-lg flex items-center justify-center transition-all"><i class="fab fa-youtube text-sm"></i></a>
                    </div>
                    <div class="flex gap-3">
                        <i class="fab fa-cc-visa text-2xl text-gray-600"></i>
                        <i class="fab fa-cc-mastercard text-2xl text-gray-600"></i>
                        <i class="fab fa-cc-paypal text-2xl text-gray-600"></i>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 py-6 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-xs text-gray-500">&copy; {{ date('Y') }} WellBooks Library. Semua Hak Dilindungi.</p>
                <div class="flex items-center gap-6 text-xs text-gray-500">
                    <a href="#" class="hover:text-primary transition">Privasi</a>
                    <a href="#" class="hover:text-primary transition">Ketentuan</a>
                    <a href="#" class="hover:text-primary transition">Bantuan</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        setTimeout(() => {
            ['flash-msg', 'flash-msg-err'].forEach(id => {
                const el = document.getElementById(id);
                if (el) { el.style.opacity = '0'; el.style.transition = 'opacity 0.5s'; setTimeout(() => el.remove(), 500); }
            });
        }, 5000);
    </script>
    <!-- Logout Confirmation Modal -->
    @auth
    <div id="logoutModal" class="hidden fixed inset-0 z-[99] flex items-center justify-center">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="document.getElementById('logoutModal').classList.add('hidden')"></div>
        <div class="relative bg-white rounded-2xl p-6 w-[340px] shadow-2xl mx-4" style="animation: fadeIn 0.2s ease-out">
            <div class="text-center">
                <div class="w-14 h-14 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-sign-out-alt text-xl text-red-500"></i>
                </div>
                <h3 class="text-base font-semibold text-gray-900 mb-1">Yakin ingin keluar?</h3>
                <p class="text-sm text-gray-400">Anda akan keluar dari akun WellBooks</p>
            </div>
            <div class="flex gap-3 mt-6">
                <button onclick="document.getElementById('logoutModal').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 transition">Batal</button>
                <button onclick="document.getElementById('logoutForm').submit()" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-medium text-white bg-red-500 hover:bg-red-600 transition">Ya, Keluar</button>
            </div>
        </div>
    </div>
    @endauth

    {{-- Floating Chat Button --}}
    @auth
        @if(!auth()->user()->isAdmin())
        <a href="{{ route('user.chat') }}" class="fixed bottom-6 right-6 z-50 group" title="Chat dengan Admin">
            <div class="w-14 h-14 bg-primary hover:bg-primary-dark rounded-full flex items-center justify-center text-white shadow-lg shadow-primary/30 transition-all hover:scale-110">
                <i class="fas fa-comments text-lg"></i>
            </div>
            @php $floatUnread = \App\Models\ChatMessage::where('user_id', auth()->id())->where('sender_type', 'admin')->where('is_read', false)->count(); @endphp
            @if($floatUnread > 0)
                <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center border-2 border-white animate-pulse">{{ $floatUnread }}</span>
            @endif
        </a>
        @endif
    @endauth

    @stack('scripts')
</body>
</html>
