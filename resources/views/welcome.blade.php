@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
<style>
    .banner-card:hover { transform: scale(1.03); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
    .banner-card { transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
    .feature-card:hover { box-shadow: 0 20px 40px rgba(0,0,0,0.08); transform: translateY(-8px); border-color: transparent; }
    .feature-card { transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
    .blog-card:hover .blog-img i { transform: scale(1.15) rotate(5deg); }
    .blog-img i { transition: transform 0.5s ease; }
    .counter { font-variant-numeric: tabular-nums; }
    .hero-pattern {
        background-image:
            radial-gradient(circle at 20% 50%, rgba(226,62,50,0.06) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(251,191,36,0.06) 0%, transparent 50%),
            radial-gradient(circle at 60% 80%, rgba(226,62,50,0.03) 0%, transparent 40%);
    }
    .section-reveal { opacity: 0; transform: translateY(40px); transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
    .section-reveal.visible { opacity: 1; transform: translateY(0); }
    .stagger-1 { transition-delay: 0.1s; }
    .stagger-2 { transition-delay: 0.2s; }
    .stagger-3 { transition-delay: 0.3s; }
    .stagger-4 { transition-delay: 0.4s; }
    .book-card-v2 { transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
    .book-card-v2:hover { transform: translateY(-12px); box-shadow: 0 30px 60px rgba(0,0,0,0.12); }
    .book-card-v2:hover .book-cover-icon { transform: scale(1.15) rotate(5deg); }
    .book-cover-icon { transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1); }
    .book-card-v2:hover .add-cart-btn { opacity: 1; transform: translateY(0); }
    .add-cart-btn { opacity: 0; transform: translateY(8px); transition: all 0.4s ease; }
    .glass-card { background: rgba(255,255,255,0.7); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); }
    .gradient-border { position: relative; }
    .gradient-border::before { content: ''; position: absolute; inset: 0; border-radius: inherit; padding: 1.5px; background: linear-gradient(135deg, rgba(226,62,50,0.3), rgba(251,191,36,0.3), rgba(226,62,50,0.1)); -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0); -webkit-mask-composite: xor; mask-composite: exclude; pointer-events: none; }
    .marquee-track { display: flex; animation: marquee 30s linear infinite; width: max-content; }
    .marquee-track:hover { animation-play-state: paused; }
    @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
    .pulse-glow { animation: pulseGlow 3s ease-in-out infinite; }
    @keyframes pulseGlow { 0%, 100% { box-shadow: 0 0 20px rgba(226,62,50,0.15); } 50% { box-shadow: 0 0 40px rgba(226,62,50,0.3); } }
    .shimmer { position: relative; overflow: hidden; }
    .shimmer::after { content: ''; position: absolute; top: 0; left: -100%; width: 50%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent); animation: shimmer 3s ease-in-out infinite; }
    @keyframes shimmer { 0% { left: -100%; } 100% { left: 200%; } }
    .stat-card { transition: all 0.3s ease; }
    .stat-card:hover { transform: scale(1.05); }
    .testimonial-card { transition: all 0.4s ease; }
    .testimonial-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
    .category-pill { transition: all 0.3s ease; }
    .category-pill:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-pattern bg-gradient-to-br from-cream via-warm to-white relative overflow-hidden min-h-[85vh] flex items-center">
        <!-- Animated decorative elements -->
        <div class="absolute top-20 left-10 w-24 h-24 bg-primary/5 rounded-full blur-2xl animate-pulse"></div>
        <div class="absolute bottom-20 right-20 w-40 h-40 bg-amber-200/20 rounded-full blur-3xl" style="animation: float 8s ease-in-out infinite;"></div>
        <div class="absolute top-1/2 right-1/4 w-3 h-3 bg-primary/20 rounded-full animate-ping" style="animation-duration: 3s;"></div>
        <div class="absolute top-1/3 left-1/4 w-2 h-2 bg-amber-400/30 rounded-full animate-ping" style="animation-duration: 4s;"></div>
        <div class="absolute bottom-1/3 left-10 w-2 h-2 bg-emerald-400/20 rounded-full animate-ping" style="animation-duration: 5s;"></div>
        <!-- Subtle grid pattern -->
        <div class="absolute inset-0 opacity-[0.015]" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23000&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20 w-full">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
                <!-- Left Content -->
                <div class="lg:w-1/2 text-center lg:text-left fade-in">
                    <div class="inline-flex items-center gap-2.5 bg-white/80 backdrop-blur-sm border border-primary/15 text-primary px-5 py-2 rounded-full text-xs font-semibold mb-8 shadow-sm hover:shadow-md transition-shadow">
                        <span class="w-2 h-2 bg-primary rounded-full animate-pulse"></span>
                        Toko Buku Online Terpercaya #1
                        <span class="w-5 h-5 bg-primary/10 rounded-full flex items-center justify-center ml-1">
                            <i class="fas fa-arrow-right text-[8px]"></i>
                        </span>
                    </div>
                    <h1 class="font-playfair text-4xl md:text-5xl lg:text-[3.75rem] font-bold text-gray-900 leading-[1.12] mb-6">
                        Temukan Buku<br>
                        <span class="text-gradient relative">
                            Favoritmu
                            <svg class="absolute -bottom-2 left-0 w-full" height="8" viewBox="0 0 200 8" fill="none"><path d="M1 5.5Q50 1 100 5t99 0" stroke="#E23E32" stroke-width="2" stroke-linecap="round" opacity="0.4"/></svg>
                        </span> di<br>
                        WellBooks Library
                    </h1>
                    <p class="text-gray-500 text-base md:text-lg mb-10 max-w-lg mx-auto lg:mx-0 leading-relaxed">
                        Jelajahi koleksi lebih dari <span class="font-semibold text-gray-700">ribuan judul buku</span> dari berbagai genre. Dari novel fiksi hingga buku ilmiah, semua tersedia di sini.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start">
                        <a href="{{ route('shop.index') }}" class="btn-primary text-white px-9 py-4 rounded-2xl font-semibold text-sm inline-flex items-center gap-2.5 shadow-lg shadow-primary/25">
                            <i class="fas fa-shopping-bag"></i> Belanja Sekarang
                        </a>
                        <a href="{{ route('about') }}" class="btn-outline px-9 py-4 rounded-2xl font-semibold text-sm inline-flex items-center gap-2.5 group">
                            Tentang Kami <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="flex items-center gap-6 sm:gap-8 mt-12 justify-center lg:justify-start">
                        <div class="stat-card text-center lg:text-left cursor-default">
                            <p class="text-3xl font-bold text-gray-900 counter">6M+</p>
                            <p class="text-xs text-gray-400 mt-1 font-medium">Buku Tersedia</p>
                        </div>
                        <div class="w-px h-12 bg-gradient-to-b from-transparent via-gray-200 to-transparent"></div>
                        <div class="stat-card text-center lg:text-left cursor-default">
                            <p class="text-3xl font-bold text-gray-900 counter">50K+</p>
                            <p class="text-xs text-gray-400 mt-1 font-medium">Pelanggan Puas</p>
                        </div>
                        <div class="w-px h-12 bg-gradient-to-b from-transparent via-gray-200 to-transparent"></div>
                        <div class="stat-card text-center lg:text-left cursor-default">
                            <div class="flex items-center gap-1.5">
                                <p class="text-3xl font-bold text-gray-900 counter">4.9</p>
                                <i class="fas fa-star text-amber-400 text-sm"></i>
                            </div>
                            <p class="text-xs text-gray-400 mt-1 font-medium">Rating Terbaik</p>
                        </div>
                    </div>
                </div>

                <!-- Right - Book Illustrations -->
                <div class="lg:w-1/2 flex justify-center">
                    <div class="relative">
                        <!-- Glow behind books -->
                        <div class="absolute inset-0 bg-gradient-to-br from-primary/10 via-amber-200/20 to-emerald-200/10 rounded-full blur-3xl scale-110"></div>
                        <!-- Main Books -->
                        <div class="relative flex items-end gap-5">
                            <div class="w-36 h-52 bg-gradient-to-br from-amber-100 to-amber-200 rounded-2xl shadow-xl flex items-center justify-center overflow-hidden transform -rotate-6 float-animation border border-amber-200/50" style="--rotate: -6deg; animation-delay: 0s;">
                                <div class="text-center p-4">
                                    <div class="w-14 h-14 mx-auto bg-amber-300/30 rounded-2xl flex items-center justify-center mb-3">
                                        <i class="fas fa-book text-3xl text-amber-600/80"></i>
                                    </div>
                                    <div class="w-10 h-0.5 bg-amber-400/30 mx-auto mb-2"></div>
                                    <p class="text-[10px] font-bold text-amber-800 uppercase tracking-wider">Adora M.</p>
                                    <div class="flex justify-center gap-0.5 mt-1.5">
                                        <div class="w-1 h-1 rounded-full bg-amber-400/50"></div>
                                        <div class="w-1 h-1 rounded-full bg-amber-400/50"></div>
                                        <div class="w-1 h-1 rounded-full bg-amber-400/50"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="w-44 h-64 bg-gradient-to-br from-emerald-100 to-teal-200 rounded-2xl shadow-2xl flex items-center justify-center overflow-hidden z-10 transform rotate-2 float-animation border border-teal-200/50" style="--rotate: 2deg; animation-delay: 1s;">
                                <div class="text-center p-4">
                                    <div class="w-16 h-16 mx-auto bg-teal-300/30 rounded-2xl flex items-center justify-center mb-3">
                                        <i class="fas fa-compass text-4xl text-teal-600/80"></i>
                                    </div>
                                    <div class="w-12 h-0.5 bg-teal-400/30 mx-auto mb-2"></div>
                                    <p class="text-xs font-bold text-teal-800">Jelajahi<br>Pengetahuanmu</p>
                                    <div class="flex justify-center gap-0.5 mt-2">
                                        <div class="w-1 h-1 rounded-full bg-teal-400/50"></div>
                                        <div class="w-1 h-1 rounded-full bg-teal-400/50"></div>
                                        <div class="w-1 h-1 rounded-full bg-teal-400/50"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="w-36 h-52 bg-gradient-to-br from-rose-100 to-pink-200 rounded-2xl shadow-xl flex items-center justify-center overflow-hidden transform rotate-6 float-animation border border-pink-200/50" style="--rotate: 6deg; animation-delay: 2s;">
                                <div class="text-center p-4">
                                    <div class="w-14 h-14 mx-auto bg-pink-300/30 rounded-2xl flex items-center justify-center mb-3">
                                        <i class="fas fa-graduation-cap text-3xl text-pink-600/80"></i>
                                    </div>
                                    <div class="w-10 h-0.5 bg-pink-400/30 mx-auto mb-2"></div>
                                    <p class="text-[10px] font-bold text-pink-800 uppercase tracking-wider">Wondergrey</p>
                                    <div class="flex justify-center gap-0.5 mt-1.5">
                                        <div class="w-1 h-1 rounded-full bg-pink-400/50"></div>
                                        <div class="w-1 h-1 rounded-full bg-pink-400/50"></div>
                                        <div class="w-1 h-1 rounded-full bg-pink-400/50"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Decorative badge -->
                        <div class="absolute -top-4 -right-4 w-18 h-18 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center shadow-lg shadow-primary/30 rotate-12 pulse-glow" style="width:4.5rem;height:4.5rem;">
                            <div class="-rotate-12 text-center">
                                <i class="fas fa-crown text-white text-lg"></i>
                                <p class="text-[7px] text-white/80 font-bold mt-0.5">BEST</p>
                            </div>
                        </div>
                        <!-- Floating review badge -->
                        <div class="absolute -bottom-6 -left-6 bg-white rounded-2xl shadow-xl p-3 flex items-center gap-2.5 border border-gray-100" style="animation: float 5s ease-in-out infinite; animation-delay: 0.5s;">
                            <div class="w-9 h-9 bg-amber-50 rounded-xl flex items-center justify-center">
                                <i class="fas fa-star text-amber-400 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-900">4.9/5.0</p>
                                <p class="text-[9px] text-gray-400">50K+ Reviews</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-14 -mt-8 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">
                @php
                $featureCards = [
                    ['icon' => 'fa-shield-halved', 'color' => 'blue', 'title' => 'Pembayaran Aman', 'desc' => '100% terjamin keamanannya'],
                    ['icon' => 'fa-truck-fast', 'color' => 'emerald', 'title' => 'Pengiriman Gratis', 'desc' => 'Pesanan di atas Rp300.000'],
                    ['icon' => 'fa-headset', 'color' => 'amber', 'title' => 'Support 24/7', 'desc' => 'Siap membantu kapan saja'],
                    ['icon' => 'fa-rotate-left', 'color' => 'purple', 'title' => 'Garansi Kembali', 'desc' => '7 hari pengembalian'],
                ];
                @endphp
                @foreach($featureCards as $idx => $fc)
                <div class="feature-card gradient-border flex items-center gap-4 p-6 rounded-2xl glass-card border border-gray-100/50 shadow-sm group cursor-default section-reveal stagger-{{ $idx + 1 }}">
                    <div class="w-14 h-14 bg-{{ $fc['color'] }}-50 rounded-2xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas {{ $fc['icon'] }} text-{{ $fc['color'] }}-500 text-lg"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">{{ $fc['title'] }}</h4>
                        <p class="text-gray-400 text-xs mt-1">{{ $fc['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Category Pills -->
    <section class="py-10 section-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <p class="text-primary font-semibold text-sm mb-2 flex items-center justify-center gap-2">
                    <span class="w-8 h-px bg-primary/40"></span> Jelajahi Kategori <span class="w-8 h-px bg-primary/40"></span>
                </p>
                <h2 class="font-playfair text-2xl md:text-3xl font-bold text-gray-900">Pilih Genre Favoritmu</h2>
            </div>
            <div class="flex flex-wrap justify-center gap-3">
                @php
                $categoryPills = [
                    ['name' => 'Fiksi', 'icon' => 'fa-book', 'gradient' => 'from-emerald-500 to-teal-600'],
                    ['name' => 'Non-Fiksi', 'icon' => 'fa-landmark', 'gradient' => 'from-blue-500 to-indigo-600'],
                    ['name' => 'Sains & Teknologi', 'icon' => 'fa-flask', 'gradient' => 'from-violet-500 to-purple-600'],
                    ['name' => 'Anak-Anak', 'icon' => 'fa-child-reaching', 'gradient' => 'from-amber-500 to-orange-600'],
                    ['name' => 'Komik & Manga', 'icon' => 'fa-masks-theater', 'gradient' => 'from-pink-500 to-rose-600'],
                    ['name' => 'Self Improvement', 'icon' => 'fa-brain', 'gradient' => 'from-cyan-500 to-blue-600'],
                ];
                @endphp
                @foreach($categoryPills as $cat)
                <a href="{{ route('shop.index') }}" class="category-pill inline-flex items-center gap-2.5 bg-white border border-gray-100 rounded-full px-5 py-3 shadow-sm hover:shadow-lg group">
                    <span class="w-8 h-8 bg-gradient-to-br {{ $cat['gradient'] }} rounded-full flex items-center justify-center shadow-sm">
                        <i class="fas {{ $cat['icon'] }} text-white text-xs"></i>
                    </span>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900 transition">{{ $cat['name'] }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Customer's Favourite -->
    <section class="py-16 section-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-12">
                <div>
                    <p class="text-primary font-semibold text-sm mb-2 flex items-center gap-2">
                        <span class="w-8 h-px bg-primary"></span> Koleksi Populer
                    </p>
                    <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900">Favorit Pelanggan</h2>
                    <p class="text-gray-400 text-sm mt-2 max-w-md">Buku-buku pilihan yang paling digemari oleh pelanggan kami</p>
                </div>
                <a href="{{ route('shop.index') }}" class="hidden sm:inline-flex items-center gap-2 bg-gray-900 text-white hover:bg-primary px-6 py-3 rounded-xl text-sm font-semibold transition-all duration-300 shadow-sm hover:shadow-lg group">
                    Lihat Semua <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-5 md:gap-7">
                @php
                $favouriteBooks = [
                    ['title' => 'Mystery of The Dark Village', 'author' => 'John Steinback', 'price' => 'Rp 131.610', 'old_price' => '', 'color' => 'from-emerald-50 via-green-50 to-teal-100', 'icon' => 'fa-tree', 'icon_color' => 'text-green-500', 'badge_color' => 'bg-emerald-500', 'sale' => false, 'rating' => '4.8'],
                    ['title' => 'Our Family Mysteries Ever', 'author' => 'James Patterson', 'price' => 'Rp 59.000', 'old_price' => 'Rp 89.000', 'color' => 'from-orange-50 via-amber-50 to-red-50', 'icon' => 'fa-users', 'icon_color' => 'text-orange-400', 'badge_color' => 'bg-orange-500', 'sale' => true, 'rating' => '4.9'],
                    ['title' => 'Secrets of the Nobel Quilt', 'author' => 'Ernest Hemingway', 'price' => 'Rp 71.650', 'old_price' => '', 'color' => 'from-amber-50 via-yellow-50 to-orange-50', 'icon' => 'fa-feather-pointed', 'icon_color' => 'text-amber-500', 'badge_color' => 'bg-amber-500', 'sale' => false, 'rating' => '4.7'],
                    ['title' => 'Kaleidoscope Chronicles', 'author' => 'Michael Crichton', 'price' => 'Rp 130.750', 'old_price' => 'Rp 199.000', 'color' => 'from-violet-50 via-purple-50 to-fuchsia-50', 'icon' => 'fa-wand-magic-sparkles', 'icon_color' => 'text-violet-400', 'badge_color' => 'bg-violet-500', 'sale' => true, 'rating' => '4.6'],
                ];
                @endphp

                @foreach($favouriteBooks as $book)
                <div class="book-card-v2 group cursor-pointer bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm">
                    <div class="relative bg-gradient-to-br {{ $book['color'] }} p-6 md:p-8 aspect-[3/4] flex items-center justify-center overflow-hidden">
                        @if($book['sale'])
                        <span class="absolute top-3 left-3 bg-primary text-white text-[10px] font-bold px-3 py-1.5 rounded-xl shadow-md z-10 shimmer">
                            <i class="fas fa-bolt mr-1"></i>SALE
                        </span>
                        @endif
                        <span class="absolute top-3 right-3 bg-white/80 backdrop-blur-sm text-gray-600 text-[10px] font-semibold px-2 py-1 rounded-lg flex items-center gap-1">
                            <i class="fas fa-star text-amber-400 text-[8px]"></i> {{ $book['rating'] }}
                        </span>
                        <!-- Decorative circles -->
                        <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full border border-current opacity-5"></div>
                        <div class="absolute -bottom-4 -left-4 w-16 h-16 rounded-full border border-current opacity-5"></div>
                        <i class="fas {{ $book['icon'] }} text-7xl {{ $book['icon_color'] }} opacity-30 book-cover-icon"></i>
                        <!-- Add to cart on hover -->
                        <div class="add-cart-btn absolute bottom-4 left-4 right-4">
                            <a href="{{ route('shop.index') }}" class="w-full bg-white/90 backdrop-blur-sm text-gray-900 hover:bg-primary hover:text-white text-xs font-semibold py-2.5 rounded-xl flex items-center justify-center gap-2 transition shadow-lg">
                                <i class="fas fa-eye text-[10px]"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                    <div class="p-4 md:p-5">
                        <p class="text-[11px] text-gray-400 mb-1.5 font-medium uppercase tracking-wide">{{ $book['author'] }}</p>
                        <h3 class="text-sm font-semibold text-gray-900 mb-3 leading-snug line-clamp-2 group-hover:text-primary transition">{{ $book['title'] }}</h3>
                        <div class="flex items-center justify-between pt-2 border-t border-gray-50">
                            <div>
                                @if($book['old_price'])
                                <span class="text-[11px] text-gray-400 line-through block">{{ $book['old_price'] }}</span>
                                @endif
                                <span class="text-sm font-bold text-primary">{{ $book['price'] }}</span>
                            </div>
                            <div class="star-rating flex gap-0.5">
                                @for($i = 0; $i < 5; $i++)
                                <i class="fas fa-star text-[9px]"></i>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="sm:hidden text-center mt-8">
                <a href="{{ route('shop.index') }}" class="btn-primary text-white px-8 py-3.5 rounded-xl font-semibold text-sm inline-flex items-center gap-2 shadow-lg shadow-primary/20">
                    Lihat Semua Buku <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Promotional Banners -->
    <section class="py-10 section-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <a href="{{ route('shop.index') }}" class="banner-card relative bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-3xl overflow-hidden p-8 md:p-10 min-h-[240px] flex items-center group">
                    <div class="absolute inset-0 opacity-5">
                        <div class="absolute top-0 left-0 w-full h-full" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;20&quot; height=&quot;20&quot; viewBox=&quot;0 0 20 20&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;%23fff&quot; fill-opacity=&quot;1&quot;%3E%3Ccircle cx=&quot;1&quot; cy=&quot;1&quot; r=&quot;1&quot;/%3E%3C/g%3E%3C/svg%3E');"></div>
                    </div>
                    <div class="absolute top-0 right-0 w-40 h-40 bg-primary/10 rounded-full blur-3xl"></div>
                    <div class="absolute bottom-0 left-0 w-32 h-32 bg-amber-500/10 rounded-full blur-3xl"></div>
                    <div class="relative z-10">
                        <span class="inline-flex items-center gap-1.5 bg-primary/20 text-primary text-xs font-bold px-4 py-1.5 rounded-full mb-4 border border-primary/10">
                            <i class="fas fa-fire text-[10px] animate-pulse"></i> PROMO SPESIAL
                        </span>
                        <h3 class="font-playfair text-3xl md:text-4xl font-bold text-white mb-2">Diskon Besar</h3>
                        <p class="text-gray-400 text-sm">Hemat hingga <span class="text-primary font-bold text-2xl">55%</span></p>
                        <span class="inline-flex items-center gap-2 text-sm text-white/60 mt-5 group-hover:text-white transition-all bg-white/5 px-4 py-2 rounded-xl border border-white/10 group-hover:border-white/20">
                            Belanja Sekarang <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </div>
                </a>

                <a href="{{ route('shop.index') }}" class="banner-card relative bg-gradient-to-br from-cream via-amber-50 to-orange-50 rounded-3xl overflow-hidden p-8 md:p-10 min-h-[240px] flex items-center group border border-amber-100/50">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-amber-300/20 rounded-full blur-3xl"></div>
                    <div class="relative z-10 flex-1">
                        <span class="inline-flex items-center gap-1.5 bg-primary/10 text-primary text-xs font-bold px-4 py-1.5 rounded-full mb-4 border border-primary/5">
                            <i class="fas fa-layer-group text-[10px]"></i> SET BUKU
                        </span>
                        <p class="font-playfair text-3xl md:text-4xl font-bold text-gray-900">Mulai Rp10.000</p>
                        <p class="text-gray-500 text-sm mt-2">Buku berkualitas harga terjangkau</p>
                        <span class="inline-flex items-center gap-2 text-sm text-gray-500 mt-5 group-hover:text-primary transition-all bg-white/50 px-4 py-2 rounded-xl border border-gray-200/50 group-hover:border-primary/20">
                            Lihat Koleksi <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </div>
                    <div class="flex-1 flex justify-end">
                        <div class="flex -space-x-4">
                            <div class="w-20 h-28 bg-gradient-to-br from-blue-200 to-blue-300 rounded-xl shadow-lg flex items-center justify-center transform -rotate-6 hover:rotate-0 transition-transform border border-blue-200/50">
                                <i class="fas fa-book text-blue-600 text-xl"></i>
                            </div>
                            <div class="w-20 h-28 bg-gradient-to-br from-emerald-200 to-emerald-300 rounded-xl shadow-lg flex items-center justify-center z-10 hover:scale-105 transition-transform border border-emerald-200/50">
                                <i class="fas fa-book-open text-emerald-600 text-xl"></i>
                            </div>
                            <div class="w-20 h-28 bg-gradient-to-br from-orange-200 to-orange-300 rounded-xl shadow-lg flex items-center justify-center transform rotate-6 hover:rotate-0 transition-transform border border-orange-200/50">
                                <i class="fas fa-book text-orange-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Bestselling Books -->
    <section class="py-16 section-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-12">
                <div>
                    <p class="text-primary font-semibold text-sm mb-2 flex items-center gap-2">
                        <span class="w-8 h-px bg-primary"></span> Paling Diminati
                    </p>
                    <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900">Buku Terlaris</h2>
                    <p class="text-gray-400 text-sm mt-2 max-w-md">Buku-buku yang sedang trending dan paling banyak dibeli</p>
                </div>
                <a href="{{ route('shop.index') }}" class="hidden sm:inline-flex items-center gap-2 bg-gray-900 text-white hover:bg-primary px-6 py-3 rounded-xl text-sm font-semibold transition-all duration-300 shadow-sm hover:shadow-lg group">
                    Lihat Semua <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-5 md:gap-7">
                @php
                $bestsellingBooks = [
                    ['title' => 'Our Family Mysteries Ever', 'author' => 'James Patterson', 'price' => 'Rp 59.000', 'old_price' => 'Rp 80.000', 'color' => 'from-orange-50 via-amber-50 to-red-50', 'icon' => 'fa-users', 'icon_color' => 'text-orange-400', 'sale' => true, 'rating' => '4.9', 'sold' => '1.2K'],
                    ['title' => 'Kaleidoscope Chronicles', 'author' => 'Michael Crichton', 'price' => 'Rp 130.750', 'old_price' => 'Rp 190.000', 'color' => 'from-violet-50 via-purple-50 to-fuchsia-50', 'icon' => 'fa-wand-magic-sparkles', 'icon_color' => 'text-violet-400', 'sale' => true, 'rating' => '4.8', 'sold' => '980'],
                    ['title' => 'First Love Shadows of Nebula', 'author' => 'John Grisham', 'price' => 'Rp 92.600', 'old_price' => '', 'color' => 'from-pink-50 via-rose-50 to-red-50', 'icon' => 'fa-heart', 'icon_color' => 'text-pink-400', 'sale' => false, 'rating' => '4.7', 'sold' => '850'],
                    ['title' => 'Love in Bloom Timeless Wisdom', 'author' => 'Octavia E. Butler', 'price' => 'Rp 92.600', 'old_price' => '', 'color' => 'from-teal-50 via-cyan-50 to-sky-50', 'icon' => 'fa-seedling', 'icon_color' => 'text-teal-400', 'sale' => false, 'rating' => '4.6', 'sold' => '720'],
                ];
                @endphp

                @foreach($bestsellingBooks as $idx => $book)
                <div class="book-card-v2 group cursor-pointer bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm">
                    <div class="relative bg-gradient-to-br {{ $book['color'] }} p-6 md:p-8 aspect-[3/4] flex items-center justify-center overflow-hidden">
                        @if($book['sale'])
                        <span class="absolute top-3 left-3 bg-primary text-white text-[10px] font-bold px-3 py-1.5 rounded-xl shadow-md z-10 shimmer">
                            <i class="fas fa-bolt mr-1"></i>SALE
                        </span>
                        @endif
                        <!-- Rank badge -->
                        <span class="absolute top-3 right-3 w-8 h-8 bg-gray-900 text-white text-xs font-bold rounded-lg flex items-center justify-center shadow-md">#{{ $idx + 1 }}</span>
                        <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full border border-current opacity-5"></div>
                        <div class="absolute -bottom-4 -left-4 w-16 h-16 rounded-full border border-current opacity-5"></div>
                        <i class="fas {{ $book['icon'] }} text-7xl {{ $book['icon_color'] }} opacity-30 book-cover-icon"></i>
                        <div class="add-cart-btn absolute bottom-4 left-4 right-4">
                            <a href="{{ route('shop.index') }}" class="w-full bg-white/90 backdrop-blur-sm text-gray-900 hover:bg-primary hover:text-white text-xs font-semibold py-2.5 rounded-xl flex items-center justify-center gap-2 transition shadow-lg">
                                <i class="fas fa-eye text-[10px]"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                    <div class="p-4 md:p-5">
                        <div class="flex items-center justify-between mb-1.5">
                            <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wide">{{ $book['author'] }}</p>
                            <span class="text-[10px] text-gray-400 font-medium"><i class="fas fa-fire text-orange-400"></i> {{ $book['sold'] }} sold</span>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-900 mb-3 leading-snug line-clamp-2 group-hover:text-primary transition">{{ $book['title'] }}</h3>
                        <div class="flex items-center justify-between pt-2 border-t border-gray-50">
                            <div>
                                @if($book['old_price'])
                                <span class="text-[11px] text-gray-400 line-through block">{{ $book['old_price'] }}</span>
                                @endif
                                <span class="text-sm font-bold text-primary">{{ $book['price'] }}</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <i class="fas fa-star text-amber-400 text-[9px]"></i>
                                <span class="text-[11px] font-semibold text-gray-600">{{ $book['rating'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 bg-gradient-to-b from-white via-gray-50/50 to-white section-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <p class="text-primary font-semibold text-sm mb-2 flex items-center justify-center gap-2">
                    <span class="w-8 h-px bg-primary/40"></span> Testimoni <span class="w-8 h-px bg-primary/40"></span>
                </p>
                <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900">Apa Kata Pelanggan Kami</h2>
                <p class="text-gray-400 text-sm mt-3 max-w-md mx-auto">Dipercaya oleh ribuan pembaca di seluruh Indonesia</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @php
                $testimonials = [
                    ['name' => 'Rakan Ahmad', 'role' => 'Book Lover', 'text' => 'Koleksi bukunya sangat lengkap dan pengirimannya cepat. Sangat rekomen untuk para pecinta buku!', 'rating' => 5, 'avatar_color' => 'from-primary to-primary-dark'],
                    ['name' => 'Siti Nurhaliza', 'role' => 'Mahasiswa', 'text' => 'Harga terjangkau dengan kualitas buku yang sangat baik. Pelayanan customer service juga ramah.', 'rating' => 5, 'avatar_color' => 'from-violet-500 to-purple-600'],
                    ['name' => 'Budi Santoso', 'role' => 'Guru', 'text' => 'Tempat terbaik untuk membeli buku pelajaran. Diskon yang ditawarkan juga sangat menarik.', 'rating' => 4, 'avatar_color' => 'from-emerald-500 to-teal-600'],
                ];
                @endphp

                @foreach($testimonials as $testi)
                <div class="testimonial-card bg-white rounded-2xl p-6 md:p-7 border border-gray-100 shadow-sm relative">
                    <div class="absolute top-6 right-6 text-primary/10 text-4xl">
                        <i class="fas fa-quote-right"></i>
                    </div>
                    <div class="flex items-center gap-0.5 mb-4">
                        @for($i = 0; $i < 5; $i++)
                        <i class="fas fa-star text-sm {{ $i < $testi['rating'] ? 'text-amber-400' : 'text-gray-200' }}"></i>
                        @endfor
                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">"{{ $testi['text'] }}"</p>
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-50">
                        <div class="w-10 h-10 bg-gradient-to-br {{ $testi['avatar_color'] }} rounded-full flex items-center justify-center text-white font-bold text-sm shadow-md">
                            {{ strtoupper(substr($testi['name'], 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $testi['name'] }}</p>
                            <p class="text-[11px] text-gray-400">{{ $testi['role'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Library Section -->
    <section class="bg-gradient-to-br from-cream via-warm to-white py-20 relative overflow-hidden section-reveal">
        <div class="absolute top-10 right-10 w-40 h-40 bg-primary/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-32 h-32 bg-amber-200/20 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
                <div class="lg:w-1/2">
                    <p class="text-primary font-semibold text-sm mb-3 flex items-center gap-2">
                        <span class="w-10 h-px bg-primary"></span> Koleksi Buku Online
                    </p>
                    <h2 class="font-playfair text-3xl md:text-4xl lg:text-[2.75rem] font-bold text-gray-900 leading-tight mb-6">
                        Perpustakaan Buku<br>Terbesar di Indonesia
                    </h2>
                    <p class="text-gray-500 mb-8 leading-relaxed text-base">Akses jutaan judul buku dari berbagai genre, penerbit, dan bahasa. Semua di satu tempat dengan pengalaman belanja yang menyenangkan.</p>

                    <div class="grid grid-cols-2 gap-4 mb-10">
                        @php
                        $features = [
                            ['icon' => 'fa-microscope', 'name' => 'Departemen Ilmiah'],
                            ['icon' => 'fa-headphones', 'name' => 'Buku Audio'],
                            ['icon' => 'fa-microchip', 'name' => 'Literatur Teknis'],
                            ['icon' => 'fa-scroll', 'name' => 'Manuskrip Langka'],
                            ['icon' => 'fa-globe', 'name' => 'Perpustakaan Global'],
                            ['icon' => 'fa-pen-fancy', 'name' => 'Sastra Klasik'],
                        ];
                        @endphp
                        @foreach($features as $feat)
                        <div class="flex items-center gap-3 group cursor-default">
                            <div class="w-8 h-8 bg-primary/8 rounded-lg flex items-center justify-center shrink-0 group-hover:bg-primary/15 transition">
                                <i class="fas {{ $feat['icon'] }} text-[11px] text-primary"></i>
                            </div>
                            <span class="text-sm text-gray-600 font-medium group-hover:text-gray-900 transition">{{ $feat['name'] }}</span>
                        </div>
                        @endforeach
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-4">
                        <a href="{{ route('shop.index') }}" class="btn-primary text-white px-8 py-3.5 rounded-2xl font-semibold text-sm inline-flex items-center gap-2.5 shadow-lg shadow-primary/25">
                            <i class="fas fa-shopping-bag"></i> Belanja Sekarang
                        </a>
                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <div class="flex -space-x-2">
                                <div class="w-7 h-7 bg-gradient-to-br from-amber-400 to-amber-500 rounded-full border-2 border-white flex items-center justify-center text-[8px] text-white font-bold">R</div>
                                <div class="w-7 h-7 bg-gradient-to-br from-emerald-400 to-emerald-500 rounded-full border-2 border-white flex items-center justify-center text-[8px] text-white font-bold">S</div>
                                <div class="w-7 h-7 bg-gradient-to-br from-blue-400 to-blue-500 rounded-full border-2 border-white flex items-center justify-center text-[8px] text-white font-bold">B</div>
                            </div>
                            <span class="text-xs">50K+ pelanggan bergabung</span>
                        </div>
                    </div>
                </div>

                <div class="lg:w-1/2 flex justify-center">
                    <div class="relative">
                        <div class="absolute inset-0 bg-gradient-to-br from-sky-100/50 to-rose-100/50 rounded-full blur-3xl scale-110"></div>
                        <div class="relative flex items-end gap-4">
                            <div class="w-40 h-56 bg-gradient-to-br from-sky-100 to-blue-200 rounded-2xl shadow-xl flex items-center justify-center transform -rotate-3 float-animation border border-blue-200/50" style="--rotate: -3deg;">
                                <div class="text-center p-5">
                                    <div class="w-12 h-12 mx-auto bg-blue-300/30 rounded-xl flex items-center justify-center mb-3">
                                        <i class="fas fa-book-open text-2xl text-blue-600/70"></i>
                                    </div>
                                    <div class="w-8 h-0.5 bg-blue-300/40 mx-auto mb-2"></div>
                                    <p class="text-[10px] font-bold text-blue-800 uppercase tracking-wider">K W Padley</p>
                                </div>
                            </div>
                            <div class="w-36 h-52 bg-gradient-to-br from-rose-100 to-red-200 rounded-2xl shadow-xl flex items-center justify-center transform rotate-6 -ml-8 float-animation border border-red-200/50" style="--rotate: 6deg; animation-delay: 1.5s;">
                                <div class="text-center p-5">
                                    <div class="w-12 h-12 mx-auto bg-red-300/30 rounded-xl flex items-center justify-center mb-3">
                                        <i class="fas fa-gem text-2xl text-red-600/70"></i>
                                    </div>
                                    <div class="w-8 h-0.5 bg-red-300/40 mx-auto mb-2"></div>
                                    <p class="text-[10px] font-bold text-red-800 uppercase tracking-wider">Flawl Diana</p>
                                </div>
                            </div>
                        </div>
                        <div class="absolute -top-4 -right-4 w-16 h-16 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center shadow-lg shadow-primary/30 pulse-glow">
                            <i class="fas fa-crown text-white text-lg"></i>
                        </div>
                        <!-- Stats floating card -->
                        <div class="absolute -bottom-4 right-0 bg-white rounded-xl shadow-lg p-3 border border-gray-100" style="animation: float 6s ease-in-out infinite; animation-delay: 1s;">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-chart-line text-emerald-500 text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-gray-900">6M+ Buku</p>
                                    <p class="text-[8px] text-gray-400">Koleksi Terlengkap</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog / Journal -->
    <section class="py-16 section-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-12">
                <div>
                    <p class="text-primary font-semibold text-sm mb-2 flex items-center gap-2">
                        <span class="w-8 h-px bg-primary"></span> Artikel Terbaru
                    </p>
                    <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900">Baca Jurnal Kami</h2>
                    <p class="text-gray-400 text-sm mt-2 max-w-md">Tips, rekomendasi, dan inspirasi dunia literasi</p>
                </div>
                <a href="#" class="hidden sm:inline-flex items-center gap-2 bg-gray-900 text-white hover:bg-primary px-6 py-3 rounded-xl text-sm font-semibold transition-all duration-300 shadow-sm hover:shadow-lg group">
                    Lihat Semua <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                @php
                $blogs = [
                    ['title' => 'Pagi ajaib bersama toko buku favorit Anda', 'excerpt' => 'Temukan ritual pagi yang sempurna dengan secangkir kopi dan buku favorit...', 'date' => '28 Oktober, 2023', 'read' => '5 min', 'color' => 'from-amber-100 via-orange-100 to-amber-50', 'icon' => 'fa-sun', 'icon_color' => 'text-amber-500', 'category' => 'Lifestyle'],
                    ['title' => 'Tema toko buku terbaik sepanjang masa', 'excerpt' => 'Jelajahi konsep-konsep toko buku paling ikonik di seluruh dunia...', 'date' => '28 Oktober, 2023', 'read' => '7 min', 'color' => 'from-rose-100 via-pink-100 to-rose-50', 'icon' => 'fa-store', 'icon_color' => 'text-rose-500', 'category' => 'Rekomendasi'],
                    ['title' => '5 Buku Terbaik untuk Pengembangan Diri', 'excerpt' => 'Buku-buku yang wajib dibaca untuk meningkatkan kualitas hidup...', 'date' => '28 Oktober, 2023', 'read' => '4 min', 'color' => 'from-blue-100 via-indigo-100 to-blue-50', 'icon' => 'fa-globe', 'icon_color' => 'text-blue-500', 'category' => 'Top Picks'],
                ];
                @endphp

                @foreach($blogs as $blog)
                <div class="blog-card group cursor-pointer bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500">
                    <div class="blog-img bg-gradient-to-br {{ $blog['color'] }} aspect-[16/10] flex items-center justify-center overflow-hidden relative">
                        <i class="fas {{ $blog['icon'] }} text-6xl {{ $blog['icon_color'] }} opacity-30"></i>
                        <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-gray-700 text-[10px] font-bold px-3.5 py-1.5 rounded-lg shadow-sm">{{ $blog['category'] }}</span>
                    </div>
                    <div class="p-5 md:p-6">
                        <div class="flex items-center gap-3 text-[11px] text-gray-400 mb-3">
                            <span class="flex items-center gap-1"><i class="far fa-calendar"></i>{{ $blog['date'] }}</span>
                            <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                            <span class="flex items-center gap-1"><i class="far fa-clock"></i>{{ $blog['read'] }}</span>
                        </div>
                        <h3 class="text-base font-semibold text-gray-900 leading-snug group-hover:text-primary transition mb-2">{{ $blog['title'] }}</h3>
                        <p class="text-xs text-gray-400 leading-relaxed line-clamp-2 mb-4">{{ $blog['excerpt'] }}</p>
                        <span class="inline-flex items-center gap-1.5 text-xs text-primary font-semibold group-hover:gap-2.5 transition-all">
                            Baca Selengkapnya <i class="fas fa-arrow-right text-[10px]"></i>
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-16 section-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-3xl p-10 md:p-16 text-center relative overflow-hidden">
                <!-- Pattern overlay -->
                <div class="absolute inset-0 opacity-5" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23fff&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
                <!-- Glow effects -->
                <div class="absolute top-0 left-1/4 w-40 h-40 bg-primary/15 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 right-1/4 w-32 h-32 bg-amber-500/10 rounded-full blur-3xl"></div>

                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary/30 to-primary/10 rounded-2xl flex items-center justify-center mx-auto mb-7 border border-primary/20">
                        <i class="fas fa-paper-plane text-primary text-xl"></i>
                    </div>
                    <h2 class="font-playfair text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-5 leading-tight">
                        Mulai Petualangan<br>Membaca Anda
                    </h2>
                    <p class="text-gray-400 max-w-xl mx-auto mb-10 text-base leading-relaxed">Dapatkan akses ke koleksi buku terlengkap dan temukan inspirasi baru setiap hari bersama WellBooks Library.</p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="{{ route('shop.index') }}" class="btn-primary text-white px-10 py-4 rounded-2xl font-semibold text-sm inline-flex items-center gap-2.5 shadow-lg shadow-primary/30">
                            <i class="fas fa-shopping-bag"></i> Belanja Sekarang
                        </a>
                        <a href="{{ route('contact') }}" class="border-2 border-gray-600 text-gray-300 hover:text-white hover:border-primary hover:bg-primary/10 px-10 py-4 rounded-2xl font-semibold text-sm transition-all duration-300 inline-flex items-center gap-2.5 group">
                            <i class="fas fa-envelope"></i> Hubungi Kami
                        </a>
                    </div>
                    <!-- Trust badges -->
                    <div class="flex items-center justify-center gap-6 mt-10 pt-8 border-t border-gray-700/50">
                        <div class="flex items-center gap-2 text-gray-500 text-xs">
                            <i class="fas fa-shield-halved text-primary/60"></i> Pembayaran Aman
                        </div>
                        <div class="w-1 h-1 bg-gray-600 rounded-full"></div>
                        <div class="flex items-center gap-2 text-gray-500 text-xs">
                            <i class="fas fa-truck-fast text-primary/60"></i> Gratis Ongkir
                        </div>
                        <div class="w-1 h-1 bg-gray-600 rounded-full"></div>
                        <div class="flex items-center gap-2 text-gray-500 text-xs">
                            <i class="fas fa-rotate-left text-primary/60"></i> 7 Hari Garansi
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Intersection Observer for scroll-reveal animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

    document.querySelectorAll('.section-reveal').forEach(el => observer.observe(el));
</script>
@endpush
