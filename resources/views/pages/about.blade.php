@extends('layouts.app')

@section('title', 'Tentang Kami')

@push('styles')
<style>
    .value-card { transition: all 0.4s ease; }
    .value-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
    .stat-card { transition: all 0.3s ease; }
    .stat-card:hover { transform: scale(1.05); }
    .timeline-dot { position: relative; }
    .timeline-dot::before { content: ''; position: absolute; top: 50%; left: -28px; transform: translateY(-50%); width: 12px; height: 12px; background: linear-gradient(135deg, #E23E32, #C62828); border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px rgba(226,62,50,0.2); }
    .timeline-dot::after { content: ''; position: absolute; top: calc(50% + 12px); left: -23px; width: 2px; height: calc(100% + 20px); background: linear-gradient(to bottom, rgba(226,62,50,0.2), transparent); }
    .timeline-dot:last-child::after { display: none; }
</style>
@endpush

@section('content')
<!-- Hero -->
<section class="bg-gradient-to-br from-cream via-warm to-white relative overflow-hidden py-20">
    <div class="absolute top-20 left-10 w-32 h-32 bg-primary/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-10 right-20 w-40 h-40 bg-amber-200/20 rounded-full blur-3xl"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm border border-primary/20 text-primary px-4 py-1.5 rounded-full text-xs font-semibold mb-6 shadow-sm">
            <i class="fas fa-info-circle"></i> Tentang WellBooks
        </div>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 mb-5">
            Tentang <span class="text-gradient">Kami</span>
        </h1>
        <p class="text-gray-500 max-w-2xl mx-auto text-base leading-relaxed">WellBooks Library adalah toko buku online terpercaya yang berkomitmen menyediakan buku-buku berkualitas untuk semua pembaca di Indonesia.</p>
    </div>
</section>

<!-- About Content -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <!-- Image/Illustration -->
            <div class="lg:w-1/2">
                <div class="relative">
                    <div class="bg-gradient-to-br from-cream to-amber-50 rounded-3xl p-10 flex items-center justify-center border border-amber-100/50">
                        <div class="flex items-end gap-5">
                            <div class="w-32 h-48 bg-gradient-to-br from-amber-100 to-amber-200 rounded-2xl shadow-xl flex items-center justify-center transform -rotate-6 float-animation" style="--rotate: -6deg;">
                                <div class="text-center">
                                    <i class="fas fa-book text-4xl text-amber-600/60 mb-2"></i>
                                    <p class="text-[9px] font-bold text-amber-700 uppercase tracking-wider">Fiksi</p>
                                </div>
                            </div>
                            <div class="w-40 h-56 bg-gradient-to-br from-emerald-100 to-teal-200 rounded-2xl shadow-2xl flex items-center justify-center z-10 transform rotate-3 float-animation" style="--rotate: 3deg; animation-delay: 1s;">
                                <div class="text-center">
                                    <i class="fas fa-book-open text-5xl text-teal-600/60 mb-2"></i>
                                    <p class="text-[10px] font-bold text-teal-700 uppercase tracking-wider">Ilmiah</p>
                                </div>
                            </div>
                            <div class="w-32 h-48 bg-gradient-to-br from-rose-100 to-pink-200 rounded-2xl shadow-xl flex items-center justify-center transform rotate-6 float-animation" style="--rotate: 6deg; animation-delay: 2s;">
                                <div class="text-center">
                                    <i class="fas fa-graduation-cap text-4xl text-pink-600/60 mb-2"></i>
                                    <p class="text-[9px] font-bold text-pink-700 uppercase tracking-wider">Edukasi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -top-4 -right-4 w-16 h-16 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center shadow-lg shadow-primary/30 rotate-12">
                        <i class="fas fa-heart text-white text-lg -rotate-12"></i>
                    </div>
                    <div class="absolute -bottom-3 -left-3 flex gap-1.5">
                        <div class="w-2.5 h-2.5 bg-primary/30 rounded-full"></div>
                        <div class="w-2.5 h-2.5 bg-primary/20 rounded-full"></div>
                        <div class="w-2.5 h-2.5 bg-primary/10 rounded-full"></div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="lg:w-1/2">
                <p class="text-primary font-semibold text-sm mb-3 flex items-center gap-2">
                    <span class="w-8 h-px bg-primary"></span> Cerita Kami
                </p>
                <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900 mb-6 leading-tight">Membawa Dunia Buku Lebih Dekat Kepada Anda</h2>
                <p class="text-gray-500 leading-relaxed mb-4">
                    WellBooks Library didirikan dengan visi sederhana: memberikan akses mudah ke buku-buku berkualitas dari seluruh dunia.
                    Kami percaya bahwa membaca adalah jendela dunia, dan setiap orang berhak mendapatkan buku yang tepat.
                </p>
                <p class="text-gray-500 leading-relaxed mb-8">
                    Dengan koleksi lebih dari ribuan judul buku dari berbagai genre dan penerbit, kami berkomitmen
                    menjadi teman setia Anda dalam perjalanan membaca. Mulai dari novel fiksi, buku ilmu pengetahuan,
                    hingga buku anak-anak, semuanya tersedia di WellBooks Library.
                </p>

                <div class="grid grid-cols-2 gap-4">
                    <div class="stat-card text-center p-5 bg-gradient-to-br from-cream to-amber-50 rounded-2xl border border-amber-100/50">
                        <div class="text-3xl font-bold text-gradient mb-1">6M+</div>
                        <div class="text-xs text-gray-500 font-medium">Buku Tersedia</div>
                    </div>
                    <div class="stat-card text-center p-5 bg-gradient-to-br from-cream to-amber-50 rounded-2xl border border-amber-100/50">
                        <div class="text-3xl font-bold text-gradient mb-1">50K+</div>
                        <div class="text-xs text-gray-500 font-medium">Pelanggan Puas</div>
                    </div>
                    <div class="stat-card text-center p-5 bg-gradient-to-br from-cream to-amber-50 rounded-2xl border border-amber-100/50">
                        <div class="text-3xl font-bold text-gradient mb-1">100+</div>
                        <div class="text-xs text-gray-500 font-medium">Penerbit Partner</div>
                    </div>
                    <div class="stat-card text-center p-5 bg-gradient-to-br from-cream to-amber-50 rounded-2xl border border-amber-100/50">
                        <div class="text-3xl font-bold text-gradient mb-1">24/7</div>
                        <div class="text-xs text-gray-500 font-medium">Layanan Support</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Perjalanan Kami / Timeline -->
<section class="py-16 bg-gradient-to-br from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-primary font-semibold text-sm mb-2">Perjalanan Kami</p>
            <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900 mb-3">Milestone WellBooks</h2>
            <p class="text-gray-500 max-w-xl mx-auto text-sm">Dari awal yang sederhana hingga menjadi toko buku online terpercaya</p>
        </div>

        <div class="max-w-3xl mx-auto pl-8">
            <div class="space-y-10">
                <div class="timeline-dot">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                        <span class="text-xs font-bold text-primary bg-primary/10 px-3 py-1 rounded-full">2018</span>
                        <h4 class="font-semibold text-gray-900 mt-3 mb-1">Awal Mula</h4>
                        <p class="text-sm text-gray-500">WellBooks Library didirikan dengan koleksi awal 500 judul buku dan mimpi besar untuk membawa literasi ke seluruh Indonesia.</p>
                    </div>
                </div>
                <div class="timeline-dot">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                        <span class="text-xs font-bold text-primary bg-primary/10 px-3 py-1 rounded-full">2020</span>
                        <h4 class="font-semibold text-gray-900 mt-3 mb-1">Ekspansi Digital</h4>
                        <p class="text-sm text-gray-500">Meluncurkan platform online dan menjangkau ribuan pembaca baru di seluruh Indonesia selama masa pandemi.</p>
                    </div>
                </div>
                <div class="timeline-dot">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                        <span class="text-xs font-bold text-primary bg-primary/10 px-3 py-1 rounded-full">2023</span>
                        <h4 class="font-semibold text-gray-900 mt-3 mb-1">50.000+ Pelanggan</h4>
                        <p class="text-sm text-gray-500">Mencapai milestone 50 ribu pelanggan aktif dengan rating kepuasan 4.9/5 dan koleksi lebih dari 6 juta buku.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-primary font-semibold text-sm mb-2">Keunggulan Kami</p>
            <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900 mb-3">Mengapa Memilih WellBooks?</h2>
            <p class="text-gray-500 max-w-xl mx-auto text-sm">Kami menawarkan pengalaman belanja buku terbaik dengan berbagai keuntungan</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="value-card bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-truck-fast text-2xl text-blue-500"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2 text-lg">Pengiriman Cepat</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Buku dikirim dengan cepat dan aman ke seluruh Indonesia dengan packaging terbaik.</p>
            </div>

            <div class="value-card bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-16 h-16 bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-money-bill-wave text-2xl text-emerald-500"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2 text-lg">Bayar di Tempat</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Tidak perlu khawatir! Bayar saat buku sudah sampai di tangan Anda (COD).</p>
            </div>

            <div class="value-card bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-16 h-16 bg-gradient-to-br from-amber-50 to-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-book-open text-2xl text-amber-500"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2 text-lg">Koleksi Lengkap</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Jutaan buku dari berbagai genre dan penerbit ternama tersedia untuk Anda.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team / Trust -->
<section class="py-16 bg-gradient-to-br from-cream via-warm to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-12">
            <div class="lg:w-1/2">
                <p class="text-primary font-semibold text-sm mb-3 flex items-center gap-2">
                    <span class="w-8 h-px bg-primary"></span> Tim Kami
                </p>
                <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900 mb-6 leading-tight">Didukung Oleh Tim yang Berdedikasi</h2>
                <p class="text-gray-500 leading-relaxed mb-6">Tim WellBooks terdiri dari para pecinta buku yang berdedikasi untuk memberikan pengalaman terbaik bagi setiap pelanggan. Kami bekerja keras setiap hari untuk memastikan buku yang tepat sampai ke tangan yang tepat.</p>
                <div class="flex items-center gap-6">
                    <div class="flex -space-x-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-200 to-blue-300 border-2 border-white flex items-center justify-center"><i class="fas fa-user text-blue-600 text-xs"></i></div>
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-200 to-emerald-300 border-2 border-white flex items-center justify-center"><i class="fas fa-user text-emerald-600 text-xs"></i></div>
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-200 to-amber-300 border-2 border-white flex items-center justify-center"><i class="fas fa-user text-amber-600 text-xs"></i></div>
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-rose-200 to-rose-300 border-2 border-white flex items-center justify-center"><i class="fas fa-user text-rose-600 text-xs"></i></div>
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-primary-dark border-2 border-white flex items-center justify-center"><span class="text-white text-xs font-bold">25+</span></div>
                    </div>
                    <p class="text-sm text-gray-500">Tim profesional siap membantu</p>
                </div>
            </div>
            <div class="lg:w-1/2 grid grid-cols-2 gap-4">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm text-center">
                    <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-shield-halved text-primary text-lg"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 text-sm mb-1">Terpercaya</h4>
                    <p class="text-xs text-gray-400">Berdiri sejak 2018</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm text-center">
                    <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-certificate text-emerald-500 text-lg"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 text-sm mb-1">Buku Asli</h4>
                    <p class="text-xs text-gray-400">100% original</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm text-center">
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-headset text-blue-500 text-lg"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 text-sm mb-1">Support 24/7</h4>
                    <p class="text-xs text-gray-400">Selalu siap membantu</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm text-center">
                    <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-star text-amber-500 text-lg"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 text-sm mb-1">Rating 4.9</h4>
                    <p class="text-xs text-gray-400">Pelanggan puas</p>
                </div>
            </div>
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
                <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white mb-4">Mulai Petualangan Membaca Anda</h2>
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
