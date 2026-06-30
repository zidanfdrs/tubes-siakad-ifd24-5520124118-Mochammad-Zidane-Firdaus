<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SIAKAD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        html,body {
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
        }
    </style>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#09090b] bg-gradient-to-br from-zinc-950 via-[#121214] to-zinc-950 flex items-center justify-center relative overflow-hidden">
    <!-- Ambient Background Glow -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none opacity-40">
        <div class="absolute -top-[30%] -left-[10%] w-[60%] h-[60%] bg-zinc-800 rounded-full blur-[140px]"></div>
        <div class="absolute -bottom-[30%] -right-[10%] w-[60%] h-[60%] bg-zinc-800/80 rounded-full blur-[140px]"></div>
    </div>

    <div class="min-h-screen w-full flex items-center justify-center px-6 relative z-10 py-12">
        <div class="max-w-5xl w-full flex items-center justify-between">
            <!-- Left Info Panel (Hidden on Mobile) -->
            <div class="hidden lg:flex lg:flex-col lg:items-start lg:justify-center lg:w-1/2 text-white pr-16">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-zinc-900 border border-zinc-800 flex items-center justify-center shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
                    </div>
                    <div>
                        <div class="text-4xl font-extrabold tracking-tight">SIAKAD</div>
                        <div class="text-zinc-400 text-base mt-0.5">Sistem Informasi Akademik</div>
                    </div>
                </div>

                <div class="mt-10 border-l-2 border-zinc-800 pl-6 space-y-6">
                    <div>
                        <h4 class="font-semibold text-zinc-200">Manajemen Akademik Terintegrasi</h4>
                        <p class="text-sm text-zinc-400 mt-1">Kemudahan dalam mengelola kartu rencana studi, data dosen, dan kurikulum dalam satu platform modern.</p>
                    </div>
                    <div>
                        <h4 class="font-semibold text-zinc-200">Jadwal Perkuliahan Real-time</h4>
                        <p class="text-sm text-zinc-400 mt-1">Lihat dan dapatkan pembaruan jadwal kelas secara instan langsung dari panel kemahasiswaan Anda.</p>
                    </div>
                </div>
            </div>

            <!-- Login Form Card -->
            <div class="w-full max-w-md bg-[#161619]/80 border border-zinc-800/80 backdrop-blur-md rounded-2xl shadow-2xl p-8 text-zinc-100">
                <div class="flex items-center gap-3 mb-6 lg:hidden">
                    <div class="w-10 h-10 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
                    </div>
                    <div>
                        <div class="text-xl font-bold tracking-tight">SIAKAD</div>
                        <div class="text-zinc-500 text-xs">Portal Akademik Terpadu</div>
                    </div>
                </div>

                <h2 class="text-2xl font-bold text-white tracking-tight">Selamat Datang</h2>
                <p class="text-sm text-zinc-400 mt-1">Silakan masuk untuk melanjutkan ke akun Anda</p>

                @if($errors->any())
                    <div class="mt-4 bg-red-950/40 border border-red-900/60 text-red-300 rounded-xl px-4 py-3 text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="mt-6 space-y-4" x-data="{show:false,loading:false}" @submit.prevent="loading=true;$el.submit()">
                    @csrf

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-1.5 block">Alamat Email</label>
                        <input type="email" name="email" placeholder="nim@student.ac.id atau admin@siakad.ac.id" value="{{ old('email') }}" required autofocus
                               class="bg-zinc-950/60 border border-zinc-800 rounded-xl px-3.5 py-2.5 text-sm w-full text-white placeholder-zinc-600 focus:outline-none focus:ring-2 focus:ring-zinc-600 focus:border-zinc-600 focus:bg-zinc-950 transition-all">
                    </div>

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-1.5 block">Kata Sandi</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password" placeholder="Masukkan kata sandi" required
                                   class="bg-zinc-950/60 border border-zinc-800 rounded-xl px-3.5 py-2.5 text-sm w-full text-white placeholder-zinc-600 focus:outline-none focus:ring-2 focus:ring-zinc-600 focus:border-zinc-600 focus:bg-zinc-950 transition-all">
                            <button type="button" @click="show = !show" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-zinc-300 transition-colors">
                                <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-7.18 0-10-7-10-7a19.79 19.79 0 014.31-5.68M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" :disabled="loading" class="w-full bg-zinc-100 hover:bg-zinc-200 text-zinc-900 py-3 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-all duration-150 active:scale-[0.98] shadow-md disabled:opacity-50">
                            <svg x-show="!loading" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path d="M2 5a2 2 0 012-2h3v2H4v10h3v2H4a2 2 0 01-2-2V5z"/></svg>
                            <svg x-show="loading" class="animate-spin w-5 h-5 text-zinc-900" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg>
                            Masuk
                        </button>
                    </div>

                    <div class="text-center text-xs text-zinc-500 hover:text-zinc-400 mt-4 transition-colors">
                        Hubungi admin jika mengalami masalah login
                    </div>

                    <div class="bg-zinc-950/60 border border-zinc-800/80 rounded-xl p-3.5 mt-5 text-xs text-zinc-400">
                        <div class="font-semibold text-zinc-200">Akun Demo:</div>
                        <div class="mt-1.5 flex justify-between gap-2 border-b border-zinc-800/60 pb-1.5">
                            <span>Admin:</span>
                            <span class="font-mono text-zinc-300">admin@siakad.ac.id <span class="text-zinc-500">/</span> admin123</span>
                        </div>
                        <div class="mt-1.5 flex justify-between gap-2">
                            <span>Mahasiswa:</span>
                            <span class="font-mono text-zinc-300">npm@student.ac.id <span class="text-zinc-500">/</span> mahasiswa123</span>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
