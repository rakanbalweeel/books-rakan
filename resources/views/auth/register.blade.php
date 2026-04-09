<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - WellBooks Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 'jakarta': ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'] },
                    colors: { 'primary': '#E23E32', 'primary-dark': '#C62828' }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        body { -webkit-font-smoothing: antialiased; }
        .auth-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 40%, #334155 70%, #0f172a 100%);
        }
        .float-shape { animation: floatUp 6s ease-in-out infinite; }
        .float-shape-2 { animation: floatUp 8s ease-in-out infinite reverse; }
        @keyframes floatUp { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-20px) rotate(3deg); } }
        .glass-input {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }
        .glass-input:focus {
            background: rgba(255,255,255,0.1);
            border-color: rgba(226,62,50,0.6);
            box-shadow: 0 0 0 3px rgba(226,62,50,0.15), 0 0 20px rgba(226,62,50,0.1);
        }
        .btn-glow {
            background: linear-gradient(135deg, #E23E32, #C62828);
            transition: all 0.3s ease;
        }
        .btn-glow:hover {
            box-shadow: 0 8px 30px rgba(226,62,50,0.4);
            transform: translateY(-1px);
        }
        .fade-in { animation: fadeIn 0.6s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
        .strength-bar { transition: all 0.3s ease; }
    </style>
</head>
<body class="auth-bg min-h-screen flex">
    <!-- Left Decorative Panel (hidden on mobile) -->
    <div class="hidden lg:flex lg:w-1/2 relative items-center justify-center overflow-hidden">
        <!-- Decorative Elements -->
        <div class="absolute top-20 left-16 w-72 h-72 bg-red-500/10 rounded-full blur-3xl float-shape"></div>
        <div class="absolute bottom-20 right-10 w-80 h-80 bg-rose-600/10 rounded-full blur-3xl float-shape-2"></div>
        <div class="absolute top-1/3 right-20 w-40 h-40 bg-red-500/8 rounded-full blur-2xl float-shape"></div>

        <div class="relative z-10 px-16 max-w-lg">
            <!-- Logo -->
            <div class="flex items-center gap-3.5 mb-12">
                <div class="w-12 h-12 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center shadow-lg shadow-primary/30 ring-2 ring-primary/20">
                    <i class="fas fa-book-open text-white text-lg"></i>
                </div>
                <div>
                    <span class="text-xl font-extrabold text-white tracking-tight">WellBooks</span>
                    <span class="block text-[10px] text-red-300/60 font-semibold tracking-[0.2em]">LIBRARY</span>
                </div>
            </div>

            <h1 class="text-4xl font-extrabold text-white leading-tight mb-5">
                Bergabung &<br>
                <span class="bg-gradient-to-r from-red-400 to-rose-400 bg-clip-text text-transparent">Mulai Membaca</span>
            </h1>
            <p class="text-[15px] text-slate-400/50 leading-relaxed mb-10">
                Buat akun gratis dan dapatkan akses ke koleksi buku terlengkap. Nikmati pengalaman belanja buku yang menyenangkan.
            </p>

            <!-- Features -->
            <div class="space-y-4">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center shrink-0 ring-1 ring-white/10">
                        <i class="fas fa-truck-fast text-red-400 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-white">Pengiriman Cepat</p>
                        <p class="text-xs text-slate-400/30 mt-0.5">Buku sampai dalam 1-3 hari kerja</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center shrink-0 ring-1 ring-white/10">
                        <i class="fas fa-shield-check text-red-400 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-white">Bergaransi</p>
                        <p class="text-xs text-slate-400/30 mt-0.5">Jaminan buku original & berkualitas</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center shrink-0 ring-1 ring-white/10">
                        <i class="fas fa-headset text-red-400 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-white">Chat Langsung</p>
                        <p class="text-xs text-slate-400/30 mt-0.5">Hubungi admin kapan saja</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12 relative">
        <div class="absolute top-8 right-8 lg:top-10 lg:right-12">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm text-slate-400/50 hover:text-slate-300 transition font-medium">
                <i class="fas fa-arrow-left text-xs"></i> Beranda
            </a>
        </div>

        <div class="w-full max-w-[420px] fade-in">
            <!-- Mobile Logo -->
            <div class="lg:hidden flex items-center gap-3 mb-10">
                <div class="w-10 h-10 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center shadow-lg shadow-primary/30">
                    <i class="fas fa-book-open text-white text-sm"></i>
                </div>
                <span class="text-lg font-extrabold text-white tracking-tight">WellBooks</span>
            </div>

            <div class="mb-8">
                <h2 class="text-2xl font-extrabold text-white mb-2">Buat Akun Baru ✨</h2>
                <p class="text-sm text-slate-400/40 font-medium">Isi data diri untuk mendaftar</p>
            </div>

            @if($errors->any())
            <div class="mb-5 bg-red-500/10 border border-red-500/20 text-red-300 px-4 py-3.5 rounded-2xl text-sm backdrop-blur-sm">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-red-500/20 rounded-xl flex items-center justify-center shrink-0">
                        <i class="fas fa-exclamation text-red-400 text-xs"></i>
                    </div>
                    <div>
                        @foreach($errors->all() as $error)
                            <p class="text-[13px]">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-[13px] font-semibold text-slate-300/60 mb-2">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center">
                            <i class="fas fa-user text-slate-400/40 text-xs"></i>
                        </div>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                               placeholder="Masukkan nama lengkap"
                               class="glass-input w-full pl-14 pr-4 py-3.5 rounded-xl text-white text-sm placeholder:text-slate-400/20 outline-none">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-[13px] font-semibold text-slate-300/60 mb-2">Email</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center">
                            <i class="fas fa-envelope text-slate-400/40 text-xs"></i>
                        </div>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               placeholder="nama@email.com"
                               class="glass-input w-full pl-14 pr-4 py-3.5 rounded-xl text-white text-sm placeholder:text-slate-400/20 outline-none">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-[13px] font-semibold text-slate-300/60 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center">
                            <i class="fas fa-lock text-slate-400/40 text-xs"></i>
                        </div>
                        <input type="password" name="password" id="password" required
                               placeholder="Minimal 8 karakter"
                               oninput="checkStrength(this.value)"
                               class="glass-input w-full pl-14 pr-12 py-3.5 rounded-xl text-white text-sm placeholder:text-slate-400/20 outline-none">
                        <button type="button" onclick="togglePassword('password', 'eyeIcon1')" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400/30 hover:text-slate-300/60 transition">
                            <i class="fas fa-eye text-xs" id="eyeIcon1"></i>
                        </button>
                    </div>
                    <!-- Password Strength -->
                    <div class="flex gap-1.5 mt-2.5">
                        <div class="h-1 flex-1 rounded-full bg-white/5 overflow-hidden"><div class="h-full strength-bar rounded-full" id="str1"></div></div>
                        <div class="h-1 flex-1 rounded-full bg-white/5 overflow-hidden"><div class="h-full strength-bar rounded-full" id="str2"></div></div>
                        <div class="h-1 flex-1 rounded-full bg-white/5 overflow-hidden"><div class="h-full strength-bar rounded-full" id="str3"></div></div>
                        <div class="h-1 flex-1 rounded-full bg-white/5 overflow-hidden"><div class="h-full strength-bar rounded-full" id="str4"></div></div>
                    </div>
                    <p class="text-[11px] mt-1.5 font-medium" id="strengthText" style="color: #475569;"></p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[13px] font-semibold text-slate-300/60 mb-2">Konfirmasi Password</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center">
                            <i class="fas fa-lock text-slate-400/40 text-xs"></i>
                        </div>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                               placeholder="Ulangi password"
                               class="glass-input w-full pl-14 pr-12 py-3.5 rounded-xl text-white text-sm placeholder:text-slate-400/20 outline-none">
                        <button type="button" onclick="togglePassword('password_confirmation', 'eyeIcon2')" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400/30 hover:text-slate-300/60 transition">
                            <i class="fas fa-eye text-xs" id="eyeIcon2"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-glow w-full py-3.5 rounded-xl text-white text-sm font-bold mt-2">
                    <i class="fas fa-user-plus mr-2 text-xs"></i>Daftar Sekarang
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-sm text-slate-400/30 font-medium">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-red-400 font-bold hover:text-red-300 transition ml-1">Masuk</a>
                </p>
            </div>

            <!-- Decorative bottom line -->
            <div class="mt-10 flex items-center justify-center gap-3">
                <div class="h-px w-12 bg-gradient-to-r from-transparent to-white/10"></div>
                <p class="text-[11px] text-slate-400/20 font-medium">WellBooks Library &copy; {{ date('Y') }}</p>
                <div class="h-px w-12 bg-gradient-to-l from-transparent to-white/10"></div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        function checkStrength(val) {
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const colors = ['#ef4444', '#f59e0b', '#22c55e', '#E23E32'];
            const labels = ['Lemah', 'Cukup', 'Kuat', 'Sangat Kuat'];

            for (let i = 1; i <= 4; i++) {
                const bar = document.getElementById('str' + i);
                if (i <= score) {
                    bar.style.width = '100%';
                    bar.style.background = colors[score - 1];
                } else {
                    bar.style.width = '0%';
                }
            }

            const text = document.getElementById('strengthText');
            if (val.length === 0) {
                text.textContent = '';
            } else {
                text.textContent = labels[score - 1] || 'Terlalu pendek';
                text.style.color = colors[score - 1] || '#475569';
            }
        }
    </script>
</body>
</html>
