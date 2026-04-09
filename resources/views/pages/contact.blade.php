@extends('layouts.app')

@section('title', 'Hubungi Kami')

@push('styles')
<style>
    .contact-card { transition: all 0.3s ease; }
    .contact-card:hover { transform: translateY(-4px); box-shadow: 0 15px 30px rgba(0,0,0,0.06); }
    .form-input:focus { border-color: #E23E32; box-shadow: 0 0 0 3px rgba(226,62,50,0.1); }
</style>
@endpush

@section('content')
<!-- Hero -->
<section class="bg-gradient-to-br from-cream via-warm to-white relative overflow-hidden py-20">
    <div class="absolute top-20 left-10 w-32 h-32 bg-primary/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-10 right-20 w-40 h-40 bg-amber-200/20 rounded-full blur-3xl"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm border border-primary/20 text-primary px-4 py-1.5 rounded-full text-xs font-semibold mb-6 shadow-sm">
            <i class="fas fa-headset"></i> Hubungi WellBooks
        </div>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 mb-5">
            Hubungi <span class="text-gradient">Kami</span>
        </h1>
        <p class="text-gray-500 max-w-2xl mx-auto text-base leading-relaxed">Punya pertanyaan atau saran? Kirimkan pesan kepada kami dan tim kami akan segera merespons.</p>
    </div>
</section>

<!-- Contact Content -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Contact Form -->
            <div class="lg:w-7/12">
                <div class="bg-white border border-gray-100 rounded-3xl p-8 md:p-10 shadow-sm">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center">
                            <i class="fas fa-pen-to-square text-primary"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-extrabold tracking-tight text-gray-900">Kirim Pesan</h2>
                            <p class="text-xs text-gray-400">Isi formulir di bawah ini</p>
                        </div>
                    </div>

                    @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-5 py-4 rounded-xl text-sm flex items-start gap-3">
                        <i class="fas fa-exclamation-circle mt-0.5 shrink-0"></i>
                        <div>
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name ?? '') }}" required
                                       class="form-input w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none transition text-sm bg-gray-50/50"
                                       placeholder="Masukkan nama Anda">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                                <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email ?? '') }}" required
                                       class="form-input w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none transition text-sm bg-gray-50/50"
                                       placeholder="email@contoh.com">
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1.5">Subjek <span class="text-red-500">*</span></label>
                            <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                                   class="form-input w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none transition text-sm bg-gray-50/50"
                                   placeholder="Subjek pesan Anda">
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1.5">Pesan <span class="text-red-500">*</span></label>
                            <textarea name="message" id="message" rows="6" required
                                      class="form-input w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none transition text-sm resize-none bg-gray-50/50"
                                      placeholder="Tulis pesan Anda...">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit"
                                class="btn-primary text-white px-8 py-3.5 rounded-xl font-semibold text-sm shadow-lg shadow-red-200 flex items-center gap-2">
                            <i class="fas fa-paper-plane"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="lg:w-5/12">
                <div class="space-y-5">
                    <div class="contact-card bg-white rounded-2xl p-6 flex items-start gap-4 border border-gray-100 shadow-sm">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl flex items-center justify-center shrink-0">
                            <i class="fas fa-map-marker-alt text-blue-500"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 text-sm mb-1">Alamat</h3>
                            <p class="text-sm text-gray-500">123 Pall Mall, London England</p>
                        </div>
                    </div>

                    <div class="contact-card bg-white rounded-2xl p-6 flex items-start gap-4 border border-gray-100 shadow-sm">
                        <div class="w-12 h-12 bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-xl flex items-center justify-center shrink-0">
                            <i class="fas fa-envelope text-emerald-500"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 text-sm mb-1">Email</h3>
                            <p class="text-sm text-gray-500">hello@wellbooks.com</p>
                            <p class="text-sm text-gray-500">support@wellbooks.com</p>
                        </div>
                    </div>

                    <div class="contact-card bg-white rounded-2xl p-6 flex items-start gap-4 border border-gray-100 shadow-sm">
                        <div class="w-12 h-12 bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl flex items-center justify-center shrink-0">
                            <i class="fas fa-phone text-amber-500"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 text-sm mb-1">Telepon</h3>
                            <p class="text-sm text-gray-500">(012) 345 6789</p>
                            <p class="text-sm text-gray-500">(012) 345 6780</p>
                        </div>
                    </div>

                    <div class="contact-card bg-white rounded-2xl p-6 flex items-start gap-4 border border-gray-100 shadow-sm">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl flex items-center justify-center shrink-0">
                            <i class="fas fa-clock text-purple-500"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 text-sm mb-1">Jam Kerja</h3>
                            <p class="text-sm text-gray-500">Senin - Jumat: 09:00 - 18:00</p>
                            <p class="text-sm text-gray-500">Sabtu: 09:00 - 14:00</p>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl p-6">
                        <h3 class="font-semibold text-white text-sm mb-4">Ikuti Media Sosial Kami</h3>
                        <div class="flex items-center gap-3">
                            <a href="#" class="w-10 h-10 bg-white/10 hover:bg-primary text-white rounded-xl flex items-center justify-center transition">
                                <i class="fab fa-facebook-f text-sm"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-white/10 hover:bg-primary text-white rounded-xl flex items-center justify-center transition">
                                <i class="fab fa-twitter text-sm"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-white/10 hover:bg-primary text-white rounded-xl flex items-center justify-center transition">
                                <i class="fab fa-instagram text-sm"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-white/10 hover:bg-primary text-white rounded-xl flex items-center justify-center transition">
                                <i class="fab fa-youtube text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map / FAQ Section -->
<section class="py-16 bg-gradient-to-br from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="text-primary font-semibold text-sm mb-2">FAQ</p>
            <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900 mb-3">Pertanyaan Umum</h2>
            <p class="text-gray-500 max-w-xl mx-auto text-sm">Jawaban untuk pertanyaan yang sering diajukan</p>
        </div>

        <div class="max-w-3xl mx-auto space-y-4">
            @php
            $faqs = [
                ['q' => 'Bagaimana cara memesan buku?', 'a' => 'Anda cukup pilih buku yang diinginkan, tambahkan ke keranjang, lalu lakukan checkout. Kami akan segera memproses pesanan Anda.'],
                ['q' => 'Berapa lama waktu pengiriman?', 'a' => 'Pengiriman biasanya memakan waktu 2-5 hari kerja tergantung lokasi Anda. Untuk wilayah Jabodetabek, pengiriman bisa sampai dalam 1-2 hari.'],
                ['q' => 'Apakah bisa bayar di tempat (COD)?', 'a' => 'Ya, kami menerima pembayaran COD (Cash on Delivery) untuk wilayah tertentu. Pilih metode pembayaran COD saat checkout.'],
                ['q' => 'Bagaimana kebijakan pengembalian buku?', 'a' => 'Kami menerima pengembalian dalam waktu 7 hari setelah buku diterima, selama buku masih dalam kondisi baik dan belum digunakan.'],
            ];
            @endphp

            @foreach($faqs as $index => $faq)
            <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <summary class="flex items-center justify-between cursor-pointer p-6 hover:bg-gray-50/50 transition">
                    <span class="font-semibold text-gray-900 text-sm pr-4">{{ $faq['q'] }}</span>
                    <i class="fas fa-chevron-down text-gray-400 text-xs group-open:rotate-180 transition-transform shrink-0"></i>
                </summary>
                <div class="px-6 pb-6 -mt-2">
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $faq['a'] }}</p>
                </div>
            </details>
            @endforeach
        </div>
    </div>
</section>
@endsection
