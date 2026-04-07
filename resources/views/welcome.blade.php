@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
<style>
    .banner-card:hover { transform: scale(1.03); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
    .banner-card { transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
    .feature-card:hover { box-shadow: 0 15px 35px rgba(0,0,0,0.08); transform: translateY(-6px); }
    .feature-card { transition: all 0.4s ease; }
    .blog-card:hover .blog-img i { transform: scale(1.15); }
    .blog-img i { transition: transform 0.5s ease; }
    .counter { font-variant-numeric: tabular-nums; }
    .hero-pattern { background-image: radial-gradient(circle at 20% 50%, rgba(226,62,50,0.05) 0%, transparent 50%), radial-gradient(circle at 80% 80%, rgba(226,62,50,0.03) 0%, transparent 50%); }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-pattern bg-gradient-to-br from-cream via-warm to-white relative overflow-hidden">
        <!-- Decorative elements -->
        <div class="absolute top-20 left-10 w-20 h-20 bg-primary/5 rounded-full blur-xl"></div>
        <div class="absolute bottom-10 right-20 w-32 h-32 bg-amber-200/20 rounded-full blur-2xl"></div>
        <div class="absolute top-1/2 right-1/4 w-2 h-2 bg-primary/30 rounded-full"></div>
        <div class="absolute top-1/3 left-1/4 w-1.5 h-1.5 bg-amber-400/40 rounded-full"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
                <!-- Left Content -->
                <div class="lg:w-1/2 text-center lg:text-left fade-in">
                    <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm border border-primary/20 text-primary px-4 py-1.5 rounded-full text-xs font-semibold mb-6 shadow-sm">
                        <span class="w-2 h-2 bg-primary rounded-full animate-pulse"></span>
                        Toko Buku Online Terpercaya
                    </div>
                    <h1 class="font-playfair text-4xl md:text-5xl lg:text-[3.5rem] font-bold text-gray-900 leading-[1.15] mb-6">
                        Temukan Buku<br>
                        <span class="text-gradient">Favoritmu</span> di<br>
                        WellBooks Library
                    </h1>
                    <p class="text-gray-500 text-base mb-8 max-w-lg mx-auto lg:mx-0 leading-relaxed">
                        Jelajahi koleksi lebih dari ribuan judul buku dari berbagai genre. Dari novel fiksi hingga buku ilmiah, semua tersedia di sini.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start">
                        <a href="{{ route('shop.index') }}" class="btn-primary text-white px-8 py-3.5 rounded-xl font-semibold text-sm inline-flex items-center gap-2">
                            <i class="fas fa-shopping-bag"></i> Belanja Sekarang
                        </a>
                        <a href="{{ route('about') }}" class="btn-outline px-8 py-3.5 rounded-xl font-semibold text-sm inline-flex items-center gap-2">
                            Tentang Kami <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="flex items-center gap-8 mt-10 justify-center lg:justify-start">
                        <div>
                            <p class="text-2xl font-bold text-gray-900 counter">6M+</p>
                            <p class="text-xs text-gray-400 mt-0.5">Buku Tersedia</p>
                        </div>
                        <div class="w-px h-10 bg-gray-200"></div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900 counter">50K+</p>
                            <p class="text-xs text-gray-400 mt-0.5">Pelanggan Puas</p>
                        </div>
                        <div class="w-px h-10 bg-gray-200"></div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900 counter">4.9</p>
                            <p class="text-xs text-gray-400 mt-0.5"><i class="fas fa-star text-amber-400"></i> Rating</p>
                        </div>
                    </div>
                </div>

                <!-- Right - Book Illustrations -->
                <div class="lg:w-1/2 flex justify-center">
                    <div class="relative">
                        <!-- Main Books -->
                        <div class="flex items-end gap-5">
                            <div class="w-36 h-52 bg-gradient-to-br from-amber-100 to-amber-200 rounded-2xl shadow-xl flex items-center justify-center overflow-hidden transform -rotate-6 float-animation" style="--rotate: -6deg; animation-delay: 0s;">
                                <div class="text-center p-4">
                                    <i class="fas fa-book text-5xl text-amber-600/70 mb-3"></i>
                                    <p class="text-[10px] font-bold text-amber-800 uppercase tracking-wider">Adora M.</p>
                                </div>
                            </div>
                            <div class="w-44 h-64 bg-gradient-to-br from-emerald-100 to-teal-200 rounded-2xl shadow-2xl flex items-center justify-center overflow-hidden z-10 transform rotate-2 float-animation" style="--rotate: 2deg; animation-delay: 1s;">
                                <div class="text-center p-4">
                                    <i class="fas fa-compass text-6xl text-teal-600/70 mb-3"></i>
                                    <p class="text-xs font-bold text-teal-800">Jelajahi<br>Pengetahuanmu</p>
                                </div>
                            </div>
                            <div class="w-36 h-52 bg-gradient-to-br from-rose-100 to-pink-200 rounded-2xl shadow-xl flex items-center justify-center overflow-hidden transform rotate-6 float-animation" style="--rotate: 6deg; animation-delay: 2s;">
                                <div class="text-center p-4">
                                    <i class="fas fa-graduation-cap text-5xl text-pink-600/70 mb-3"></i>
                                    <p class="text-[10px] font-bold text-pink-800 uppercase tracking-wider">Wondergrey</p>
                                </div>
                            </div>
                        </div>
                        <!-- Decorative badge -->
                        <div class="absolute -top-3 -right-3 w-16 h-16 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center shadow-lg shadow-primary/30 rotate-12">
                            <i class="fas fa-crown text-white text-lg -rotate-12"></i>
                        </div>
                        <!-- Decorative dots -->
                        <div class="absolute -bottom-4 -left-4 flex gap-1.5">
                            <div class="w-2.5 h-2.5 bg-primary/30 rounded-full"></div>
                            <div class="w-2.5 h-2.5 bg-primary/20 rounded-full"></div>
                            <div class="w-2.5 h-2.5 bg-primary/10 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-12 -mt-6 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                <div class="feature-card flex items-center gap-4 p-5 rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center shrink-0">
                        <i class="fas fa-credit-card text-blue-500"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">Pembayaran Aman</h4>
                        <p class="text-gray-400 text-xs mt-0.5">100% terjamin keamanannya</p>
                    </div>
                </div>
                <div class="feature-card flex items-center gap-4 p-5 rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center shrink-0">
                        <i class="fas fa-truck-fast text-emerald-500"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">Pengiriman Gratis</h4>
                        <p class="text-gray-400 text-xs mt-0.5">Pesanan di atas Rp300.000</p>
                    </div>
                </div>
                <div class="feature-card flex items-center gap-4 p-5 rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center shrink-0">
                        <i class="fas fa-headset text-amber-500"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">Support 24/7</h4>
                        <p class="text-gray-400 text-xs mt-0.5">Siap membantu kapan saja</p>
                    </div>
                </div>
                <div class="feature-card flex items-center gap-4 p-5 rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center shrink-0">
                        <i class="fas fa-rotate-left text-purple-500"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">Garansi Kembali</h4>
                        <p class="text-gray-400 text-xs mt-0.5">7 hari pengembalian</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Customer's Favourite -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-12">
                <div>
                    <p class="text-primary font-semibold text-sm mb-2">Koleksi Populer</p>
                    <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900">Favorit Pelanggan</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="hidden sm:inline-flex items-center gap-2 border-2 border-gray-900 text-gray-900 hover:bg-gray-900 hover:text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition">
                    Lihat Semua <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @php
                $favouriteBooks = [
                    ['title' => 'Mystery of The Dark Village', 'author' => 'John Steinback', 'price' => 'Rp 131.610', 'old_price' => '', 'color' => 'from-emerald-50 to-green-100', 'icon' => 'fa-tree', 'icon_color' => 'text-green-600', 'sale' => false],
                    ['title' => 'Our Family Mysteries Ever', 'author' => 'James Patterson', 'price' => 'Rp 59.000', 'old_price' => 'Rp 89.000', 'color' => 'from-orange-50 to-red-50', 'icon' => 'fa-users', 'icon_color' => 'text-orange-500', 'sale' => true],
                    ['title' => 'Secrets of the Nobel Quilt', 'author' => 'Ernest Hemingway', 'price' => 'Rp 71.650', 'old_price' => '', 'color' => 'from-amber-50 to-yellow-50', 'icon' => 'fa-feather-pointed', 'icon_color' => 'text-amber-600', 'sale' => false],
                    ['title' => 'Kaleidoscope Chronicles', 'author' => 'Michael Crichton', 'price' => 'Rp 130.750', 'old_price' => 'Rp 199.000', 'color' => 'from-violet-50 to-purple-50', 'icon' => 'fa-wand-magic-sparkles', 'icon_color' => 'text-violet-500', 'sale' => true],
                ];
                @endphp

                @foreach($favouriteBooks as $book)
                <div class="book-card group cursor-pointer bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm">
                    <div class="relative bg-gradient-to-br {{ $book['color'] }} p-8 aspect-[3/4] flex items-center justify-center overflow-hidden">
                        @if($book['sale'])
                        <span class="absolute top-3 right-3 bg-primary text-white text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-sm">DISKON</span>
                        @endif
                        <i class="fas {{ $book['icon'] }} text-6xl {{ $book['icon_color'] }} opacity-50 group-hover:scale-110 group-hover:opacity-70 transition-all duration-500"></i>
                    </div>
                    <div class="p-4">
                        <p class="text-[11px] text-gray-400 mb-1 font-medium">{{ $book['author'] }}</p>
                        <h3 class="text-sm font-semibold text-gray-900 mb-3 leading-tight line-clamp-2 group-hover:text-primary transition">{{ $book['title'] }}</h3>
                        <div class="flex items-center justify-between">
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
                <a href="{{ route('shop.index') }}" class="btn-primary text-white px-8 py-3 rounded-xl font-semibold text-sm inline-flex items-center gap-2">
                    Lihat Semua Buku <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Promotional Banners -->
    <section class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <a href="{{ route('shop.index') }}" class="banner-card relative bg-gradient-to-br from-gray-900 to-gray-800 rounded-3xl overflow-hidden p-8 md:p-10 min-h-[220px] flex items-center group">
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute top-4 left-4 text-white text-7xl opacity-20"><i class="fas fa-percent"></i></div>
                        <div class="absolute bottom-4 right-4 text-white text-5xl opacity-10"><i class="fas fa-tag"></i></div>
                    </div>
                    <div class="relative z-10">
                        <span class="inline-block bg-primary/20 text-primary text-xs font-bold px-3 py-1 rounded-full mb-3">PROMO SPESIAL</span>
                        <h3 class="font-playfair text-3xl md:text-4xl font-bold text-white mb-1">Diskon Besar</h3>
                        <p class="text-gray-400 text-sm">Hemat hingga <span class="text-primary font-bold text-lg">55%</span></p>
                        <span class="inline-flex items-center gap-1 text-sm text-white/70 mt-4 group-hover:text-white transition">Belanja Sekarang <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i></span>
                    </div>
                </a>

                <a href="{{ route('shop.index') }}" class="banner-card relative bg-gradient-to-br from-cream to-amber-50 rounded-3xl overflow-hidden p-8 md:p-10 min-h-[220px] flex items-center group border border-amber-100/50">
                    <div class="relative z-10 flex-1">
                        <span class="inline-block bg-primary/10 text-primary text-xs font-bold px-3 py-1 rounded-full mb-3">SET BUKU</span>
                        <p class="font-playfair text-3xl md:text-4xl font-bold text-gray-900">Mulai Rp10.000</p>
                        <p class="text-gray-500 text-sm mt-2">Jelajahi pengetahuanmu</p>
                        <span class="inline-flex items-center gap-1 text-sm text-gray-500 mt-4 group-hover:text-primary transition">Lihat Koleksi <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i></span>
                    </div>
                    <div class="flex-1 flex justify-end">
                        <div class="flex -space-x-5">
                            <div class="w-20 h-28 bg-gradient-to-br from-blue-200 to-blue-300 rounded-xl shadow-lg flex items-center justify-center transform -rotate-6">
                                <i class="fas fa-book text-blue-600 text-xl"></i>
                            </div>
                            <div class="w-20 h-28 bg-gradient-to-br from-emerald-200 to-emerald-300 rounded-xl shadow-lg flex items-center justify-center z-10">
                                <i class="fas fa-book-open text-emerald-600 text-xl"></i>
                            </div>
                            <div class="w-20 h-28 bg-gradient-to-br from-orange-200 to-orange-300 rounded-xl shadow-lg flex items-center justify-center transform rotate-6">
                                <i class="fas fa-book text-orange-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Bestselling Books -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-12">
                <div>
                    <p class="text-primary font-semibold text-sm mb-2">Paling Diminati</p>
                    <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900">Buku Terlaris</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="hidden sm:inline-flex items-center gap-2 border-2 border-gray-900 text-gray-900 hover:bg-gray-900 hover:text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition">
                    Lihat Semua <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @php
                $bestsellingBooks = [
                    ['title' => 'Our Family Mysteries Ever', 'author' => 'James Patterson', 'price' => 'Rp 59.000', 'old_price' => 'Rp 80.000', 'color' => 'from-orange-50 to-red-50', 'icon' => 'fa-users', 'icon_color' => 'text-orange-500', 'sale' => true],
                    ['title' => 'Kaleidoscope Chronicles', 'author' => 'Michael Crichton', 'price' => 'Rp 130.750', 'old_price' => 'Rp 190.000', 'color' => 'from-violet-50 to-purple-50', 'icon' => 'fa-wand-magic-sparkles', 'icon_color' => 'text-violet-500', 'sale' => true],
                    ['title' => 'First Love Shadows of Nebula', 'author' => 'John Grisham', 'price' => 'Rp 92.600', 'old_price' => '', 'color' => 'from-pink-50 to-rose-50', 'icon' => 'fa-heart', 'icon_color' => 'text-pink-500', 'sale' => false],
                    ['title' => 'Love in Bloom Timeless Wisdom', 'author' => 'Octavia E. Butler', 'price' => 'Rp 92.600', 'old_price' => '', 'color' => 'from-teal-50 to-cyan-50', 'icon' => 'fa-seedling', 'icon_color' => 'text-teal-500', 'sale' => false],
                ];
                @endphp

                @foreach($bestsellingBooks as $book)
                <div class="book-card group cursor-pointer bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm">
                    <div class="relative bg-gradient-to-br {{ $book['color'] }} p-8 aspect-[3/4] flex items-center justify-center overflow-hidden">
                        @if($book['sale'])
                        <span class="absolute top-3 right-3 bg-primary text-white text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-sm">DISKON</span>
                        @endif
                        <i class="fas {{ $book['icon'] }} text-6xl {{ $book['icon_color'] }} opacity-50 group-hover:scale-110 group-hover:opacity-70 transition-all duration-500"></i>
                    </div>
                    <div class="p-4">
                        <p class="text-[11px] text-gray-400 mb-1 font-medium">{{ $book['author'] }}</p>
                        <h3 class="text-sm font-semibold text-gray-900 mb-3 leading-tight line-clamp-2 group-hover:text-primary transition">{{ $book['title'] }}</h3>
                        <div class="flex items-center justify-between">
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
        </div>
    </section>

    <!-- Library Section -->
    <section class="bg-gradient-to-br from-cream via-warm to-white py-20 relative overflow-hidden">
        <div class="absolute top-10 right-10 w-40 h-40 bg-primary/5 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
                <div class="lg:w-1/2">
                    <p class="text-primary font-semibold text-sm mb-3 flex items-center gap-2">
                        <span class="w-8 h-px bg-primary"></span> Koleksi Buku Online
                    </p>
                    <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900 leading-tight mb-6">
                        Perpustakaan Buku<br>Terbesar di Dunia
                    </h2>
                    <p class="text-gray-500 mb-8 leading-relaxed">Akses jutaan judul buku dari berbagai genre, penerbit, dan bahasa. Semua di satu tempat.</p>

                    <div class="grid grid-cols-2 gap-4 mb-8">
                        @php
                        $features = ['Departemen Ilmiah', 'Buku Audio', 'Literatur Teknis', 'Manuskrip Langka', 'Perpustakaan Global', 'Sastra Klasik'];
                        @endphp
                        @foreach($features as $feat)
                        <div class="flex items-center gap-2.5">
                            <div class="w-5 h-5 bg-primary/10 rounded-full flex items-center justify-center shrink-0">
                                <i class="fas fa-check text-[8px] text-primary"></i>
                            </div>
                            <span class="text-sm text-gray-600">{{ $feat }}</span>
                        </div>
                        @endforeach
                    </div>

                    <a href="{{ route('shop.index') }}" class="btn-primary text-white px-8 py-3.5 rounded-xl font-semibold text-sm inline-flex items-center gap-2">
                        <i class="fas fa-shopping-bag"></i> Belanja Sekarang
                    </a>
                </div>

                <div class="lg:w-1/2 flex justify-center">
                    <div class="relative">
                        <div class="flex items-end gap-4">
                            <div class="w-40 h-56 bg-gradient-to-br from-sky-100 to-blue-200 rounded-2xl shadow-xl flex items-center justify-center transform -rotate-3 float-animation" style="--rotate: -3deg;">
                                <div class="text-center p-5">
                                    <i class="fas fa-book-open text-4xl text-blue-600/60 mb-3"></i>
                                    <p class="text-[10px] font-bold text-blue-800 uppercase tracking-wider">K W Padley</p>
                                </div>
                            </div>
                            <div class="w-36 h-52 bg-gradient-to-br from-rose-100 to-red-200 rounded-2xl shadow-xl flex items-center justify-center transform rotate-6 -ml-8 float-animation" style="--rotate: 6deg; animation-delay: 1.5s;">
                                <div class="text-center p-5">
                                    <i class="fas fa-gem text-4xl text-red-600/60 mb-3"></i>
                                    <p class="text-[10px] font-bold text-red-800 uppercase tracking-wider">Flawl Diana</p>
                                </div>
                            </div>
                        </div>
                        <div class="absolute -top-4 -right-4 w-16 h-16 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center shadow-lg shadow-primary/30">
                            <i class="fas fa-crown text-white text-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog / Journal -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-12">
                <div>
                    <p class="text-primary font-semibold text-sm mb-2">Artikel Terbaru</p>
                    <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900">Baca Jurnal Kami</h2>
                </div>
                <a href="#" class="hidden sm:inline-flex items-center gap-2 border-2 border-gray-900 text-gray-900 hover:bg-gray-900 hover:text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition">
                    Lihat Semua <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @php
                $blogs = [
                    ['title' => 'Pagi ajaib bersama toko buku favorit Anda', 'date' => '28 Oktober, 2023', 'comments' => '0', 'color' => 'from-amber-100 to-orange-100', 'icon' => 'fa-sun', 'category' => 'Lifestyle'],
                    ['title' => 'Tema toko buku terbaik sepanjang masa', 'date' => '28 Oktober, 2023', 'comments' => '0', 'color' => 'from-rose-100 to-pink-100', 'icon' => 'fa-store', 'category' => 'Rekomendasi'],
                    ['title' => '5 Buku Terbaik untuk KTT Dunia 2023', 'date' => '28 Oktober, 2023', 'comments' => '0', 'color' => 'from-blue-100 to-indigo-100', 'icon' => 'fa-globe', 'category' => 'Top Picks'],
                ];
                @endphp

                @foreach($blogs as $blog)
                <div class="blog-card group cursor-pointer bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-400">
                    <div class="blog-img bg-gradient-to-br {{ $blog['color'] }} aspect-[16/10] flex items-center justify-center overflow-hidden relative">
                        <i class="fas {{ $blog['icon'] }} text-6xl text-white/50"></i>
                        <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-gray-700 text-[10px] font-bold px-3 py-1 rounded-full">{{ $blog['category'] }}</span>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center gap-3 text-[11px] text-gray-400 mb-3">
                            <span><i class="far fa-calendar mr-1"></i>{{ $blog['date'] }}</span>
                            <span>&bull;</span>
                            <span><i class="far fa-comment mr-1"></i>{{ $blog['comments'] }} komentar</span>
                        </div>
                        <h3 class="text-base font-semibold text-gray-900 leading-snug group-hover:text-primary transition">{{ $blog['title'] }}</h3>
                        <span class="inline-flex items-center gap-1 text-xs text-primary font-medium mt-3 group-hover:gap-2 transition-all">Baca Selengkapnya <i class="fas fa-arrow-right text-[10px]"></i></span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-3xl p-10 md:p-16 text-center relative overflow-hidden">
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-10 left-10 text-white text-8xl"><i class="fas fa-quote-left"></i></div>
                    <div class="absolute bottom-10 right-10 text-white text-6xl"><i class="fas fa-book-open"></i></div>
                </div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-primary/20 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-paper-plane text-primary text-xl"></i>
                    </div>
                    <h2 class="font-playfair text-3xl md:text-4xl font-bold text-white mb-4">Mulai Petualangan Membaca Anda</h2>
                    <p class="text-gray-400 max-w-xl mx-auto mb-8">Dapatkan akses ke koleksi buku terlengkap dan temukan inspirasi baru setiap hari bersama WellBooks Library.</p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="{{ route('shop.index') }}" class="btn-primary text-white px-8 py-3.5 rounded-xl font-semibold text-sm inline-flex items-center gap-2">
                            <i class="fas fa-shopping-bag"></i> Belanja Sekarang
                        </a>
                        <a href="{{ route('contact') }}" class="border-2 border-gray-600 text-gray-300 hover:text-white hover:border-gray-400 px-8 py-3.5 rounded-xl font-semibold text-sm transition inline-flex items-center gap-2">
                            <i class="fas fa-envelope"></i> Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
