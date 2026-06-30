@extends('layouts.app')

@section('page-title', 'Dashboard Admin')
@section('breadcrumb', 'Beranda / Dashboard')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --teal: #0D9488;
        --rose: #E11D48;
        --amber: #D97706;
        --emerald: #059669;
        --surface: #FAFAF9;
    }

    .df { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }

    @keyframes rise {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .ani { animation: rise .55s cubic-bezier(.22,1,.36,1) both; }
    .d1{animation-delay:.04s}.d2{animation-delay:.08s}.d3{animation-delay:.12s}
    .d4{animation-delay:.16s}.d5{animation-delay:.22s}.d6{animation-delay:.28s}
    .d7{animation-delay:.34s}.d8{animation-delay:.40s}

    .hero-banner {
        background: linear-gradient(135deg, #1C1917 0%, #292524 40%, #1C1917 100%);
        position: relative; overflow: hidden;
    }
    .hero-banner::before {
        content:''; position:absolute; top:-60%; right:-15%;
        width:480px; height:480px;
        background: radial-gradient(circle, rgba(13,148,136,.18) 0%, transparent 65%);
        border-radius:50%; pointer-events:none;
    }
    .hero-banner::after {
        content:''; position:absolute; bottom:-50%; left:8%;
        width:360px; height:360px;
        background: radial-gradient(circle, rgba(217,119,6,.1) 0%, transparent 65%);
        border-radius:50%; pointer-events:none;
    }

    /* ── Stat card ── */
    .scard {
        position:relative; overflow:hidden;
        transition: transform .3s cubic-bezier(.22,1,.36,1), box-shadow .3s ease;
    }
    .scard:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,.07); }
    .scard .accent-bar {
        position:absolute; top:0; left:0; width:4px; height:100%; border-radius:12px 0 0 12px;
    }
    .scard .icon-box {
        width:48px; height:48px; border-radius:14px;
        display:flex; align-items:center; justify-content:center; flex-shrink:0;
    }

    /* ── Quick action ── */
    .qact {
        transition: all .25s ease; position:relative; overflow:hidden;
    }
    .qact:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(0,0,0,.06); }
    .qact .qicon {
        width:42px; height:42px; border-radius:12px;
        display:flex; align-items:center; justify-content:center; flex-shrink:0;
        transition: transform .25s ease;
    }
    .qact:hover .qicon { transform:scale(1.08); }

    /* ── Tabel ── */
    .dtable thead th {
        font-size:.65rem; letter-spacing:.06em; text-transform:uppercase;
        font-weight:700; color:#71717A;
    }
    .dtable tbody tr { transition: background .15s ease; }
    .dtable tbody tr:hover { background:#FAFAF9; }

    /* ── Jadwal item ── */
    .sched {
        transition: all .2s ease;
        border-left:3px solid transparent;
    }
    .sched:hover {
        background:#FAFAF9;
        border-left-color: var(--teal);
    }

    /* ── Rank badge ── */
    .rbadge {
        width:26px; height:26px; border-radius:8px;
        display:flex; align-items:center; justify-content:center;
        font-size:.65rem; font-weight:800; flex-shrink:0;
    }

    /* ── Chart card ── */
    .ccard { transition: box-shadow .3s ease; }
    .ccard:hover { box-shadow: 0 8px 28px rgba(0,0,0,.06); }

    /* ── Scrollbar ── */
    ::-webkit-scrollbar { width:5px; height:5px; }
    ::-webkit-scrollbar-track { background:transparent; }
    ::-webkit-scrollbar-thumb { background:#D4D4D4; border-radius:4px; }

    /* ── Pulse dot ── */
    @keyframes pulse-dot {
        0%,100%{ opacity:1; transform:scale(1); }
        50%{ opacity:.5; transform:scale(1.6); }
    }
    .pulse-dot { animation: pulse-dot 2s ease-in-out infinite; }

    @media (prefers-reduced-motion: reduce) {
        .ani, .pulse-dot { animation: none !important; }
        .scard:hover, .qact:hover { transform: none !important; }
    }
</style>
@endpush

@section('content')
<div class="df space-y-5">

    <!-- <div class="hero-banner rounded-2xl p-6 md:p-8 text-white ani relative z-10">
        <div class="relative z-10 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <p class="text-stone-500 text-xs font-semibold uppercase tracking-widest">
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </p>
                <h1 class="text-2xl md:text-3xl font-extrabold mt-1.5 tracking-tight">
                    Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}
                </h1>
                <p class="text-stone-500 text-sm mt-2 max-w-lg leading-relaxed">
                    Pantau ringkasan data akademik terkini dan kelola seluruh sistem dari satu tempat.
                </p>
            </div>
            <div class="flex items-center gap-5 flex-shrink-0">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 pulse-dot"></span>
                    <span class="text-xs text-stone-500 font-medium">Sistem Aktif</span>
                </div>
                <div class="flex items-center gap-1.5 bg-white/5 backdrop-blur rounded-lg px-3 py-1.5 border border-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5 text-stone-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span class="text-xs text-stone-300 font-mono font-semibold">{{ \Carbon\Carbon::now()->format('H:i') }}</span>
                    <span class="text-[10px] text-stone-500">WIB</span>
                </div>
            </div>
        </div>
    </div> -->

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="scard bg-white rounded-2xl p-5 shadow-sm border border-gray-100 ani d1">
            <div class="accent-bar" style="background:var(--teal)"></div>
            <div class="flex items-start justify-between pl-3">
                <div>
                    <p class="text-[11px] text-zinc-500 font-bold uppercase tracking-widest">Total Dosen</p>
                    <p class="text-[2rem] font-extrabold text-zinc-900 mt-1 leading-none">{{ number_format($totalDosen ?? 0) }}</p>
                    <p class="text-[11px] text-zinc-400 mt-2 font-medium">Tenaga Pengajar Aktif</p>
                </div>
                <div class="icon-box bg-teal-50 text-teal-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm-1.2 6.437a4.375 4.375 0 0 0-5.1 0 1.125 1.125 0 0 0-.419.872.11.11 0 0 0 .11.11h5.818a.11.11 0 0 0 .11-.11 1.125 1.125 0 0 0-.419-.872Z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="scard bg-white rounded-2xl p-5 shadow-sm border border-gray-100 ani d2">
            <div class="accent-bar" style="background:var(--rose)"></div>
            <div class="flex items-start justify-between pl-3">
                <div>
                    <p class="text-[11px] text-zinc-500 font-bold uppercase tracking-widest">Mahasiswa</p>
                    <p class="text-[2rem] font-extrabold text-zinc-900 mt-1 leading-none">{{ number_format($totalMahasiswa ?? 0) }}</p>
                    <p class="text-[11px] text-zinc-400 mt-2 font-medium">Total Mahasiswa Terdaftar</p>
                </div>
                <div class="icon-box bg-rose-50 text-rose-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="scard bg-white rounded-2xl p-5 shadow-sm border border-gray-100 ani d3">
            <div class="accent-bar" style="background:var(--amber)"></div>
            <div class="flex items-start justify-between pl-3">
                <div>
                    <p class="text-[11px] text-zinc-500 font-bold uppercase tracking-widest">Mata Kuliah</p>
                    <p class="text-[2rem] font-extrabold text-zinc-900 mt-1 leading-none">{{ number_format($totalMatakuliah ?? 0) }}</p>
                    <p class="text-[11px] text-zinc-400 mt-2 font-medium">Daftar Mata Kuliah</p>
                </div>
                <div class="icon-box bg-amber-50 text-amber-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-16.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-16.25v16.25" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="scard bg-white rounded-2xl p-5 shadow-sm border border-gray-100 ani d4">
            <div class="accent-bar" style="background:var(--emerald)"></div>
            <div class="flex items-start justify-between pl-3">
                <div>
                    <p class="text-[11px] text-zinc-500 font-bold uppercase tracking-widest">Total KRS</p>
                    <p class="text-[2rem] font-extrabold text-zinc-900 mt-1 leading-none">{{ number_format($totalKRS ?? 0) }}</p>
                    <p class="text-[11px] text-zinc-400 mt-2 font-medium">Transaksi KRS</p>
                </div>
                <div class="icon-box bg-emerald-50 text-emerald-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 ani d5">
        <h3 class="text-[11px] font-bold text-zinc-400 uppercase tracking-widest mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <a href="{{ route('admin.mahasiswa.create') }}" class="qact flex flex-col sm:flex-row items-center sm:items-start gap-2.5 sm:gap-3 p-3.5 rounded-xl border border-gray-100">
                <div class="qicon bg-teal-50 text-teal-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                </div>
                <div class="text-center sm:text-left">
                    <span class="text-sm font-semibold text-zinc-800">Tambah Mahasiswa</span>
                    <p class="text-[10px] text-zinc-400 mt-0.5 hidden sm:block">Input data mahasiswa baru</p>
                </div>
            </a>
            <a href="{{ route('admin.matakuliah.create') }}" class="qact flex flex-col sm:flex-row items-center sm:items-start gap-2.5 sm:gap-3 p-3.5 rounded-xl border border-gray-100">
                <div class="qicon bg-amber-50 text-amber-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-16.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-16.25v16.25" /></svg>
                </div>
                <div class="text-center sm:text-left">
                    <span class="text-sm font-semibold text-zinc-800">Tambah Mata Kuliah</span>
                    <p class="text-[10px] text-zinc-400 mt-0.5 hidden sm:block">Buat mata kuliah baru</p>
                </div>
            </a>
            <a href="{{ route('admin.jadwal.create') }}" class="qact flex flex-col sm:flex-row items-center sm:items-start gap-2.5 sm:gap-3 p-3.5 rounded-xl border border-gray-100">
                <div class="qicon bg-rose-50 text-rose-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </div>
                <div class="text-center sm:text-left">
                    <span class="text-sm font-semibold text-zinc-800">Buat Jadwal</span>
                    <p class="text-[10px] text-zinc-400 mt-0.5 hidden sm:block">Atur jadwal perkuliahan</p>
                </div>
            </a>
            <a href="{{ route('admin.krs.index') }}" class="qact flex flex-col sm:flex-row items-center sm:items-start gap-2.5 sm:gap-3 p-3.5 rounded-xl border border-gray-100">
                <div class="qicon bg-emerald-50 text-emerald-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                </div>
                <div class="text-center sm:text-left">
                    <span class="text-sm font-semibold text-zinc-800">Kelola KRS</span>
                    <p class="text-[10px] text-zinc-400 mt-0.5 hidden sm:block">Verifikasi dan proses KRS</p>
                </div>
            </a>
        </div>
    </div> -->

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden ccard ani d6">
            <div class="px-6 py-5 flex items-center justify-between border-b border-gray-50">
                <div>
                    <h3 class="font-bold text-zinc-900 text-[15px]">Mata Kuliah Terpopuler</h3>
                    <p class="text-[11px] text-zinc-400 mt-0.5">Berdasarkan jumlah peminat di KRS</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-amber-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                    </svg>
                </div>
            </div>
            <div class="p-6">
                @if(!empty($topCourses) && count($topCourses) > 0)
                    <div style="height:260px;">
                        <canvas id="topCoursesChart"></canvas>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center h-[260px] text-center">
                        <div class="w-16 h-16 rounded-2xl bg-zinc-50 flex items-center justify-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" class="w-8 h-8 text-zinc-300">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-zinc-400">Belum ada data peminat</p>
                        <p class="text-xs text-zinc-300 mt-1">Data akan muncul setelah ada transaksi KRS</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-1 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden ccard ani d7">
            <div class="px-6 py-5 flex items-center justify-between border-b border-gray-50">
                <div>
                    <h3 class="font-bold text-zinc-900 text-[15px]">Jadwal Hari Ini</h3>
                    <p class="text-[11px] text-zinc-400 mt-0.5">{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-zinc-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-zinc-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </div>
            </div>
            <div class="p-4 space-y-2 max-h-[300px] overflow-y-auto">
                @forelse($todayJadwals as $jadwal)
                    <div class="sched rounded-xl p-4 bg-zinc-50/70 border border-zinc-100">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-semibold text-zinc-900 text-sm truncate">{{ $jadwal->matakuliah->nama_matakuliah ?? '-' }}</p>
                                <p class="text-[11px] text-zinc-500 mt-1">
                                    {{ $jadwal->dosen->nama ?? '-' }}
                                </p>
                                <span class="inline-block mt-2 text-[10px] font-bold uppercase tracking-wider text-zinc-500 bg-white border border-zinc-200 rounded-md px-2 py-0.5">
                                    Kelas {{ $jadwal->kelas }}
                                </span>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-sm font-bold text-zinc-800 font-mono">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}</p>
                                <p class="text-[10px] text-zinc-400 font-mono">{{ \Carbon\Carbon::parse($jadwal->jam_selesai ?? $jadwal->jam_mulai)->format('H:i') }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-10 text-center">
                        <div class="w-14 h-14 rounded-2xl bg-zinc-50 flex items-center justify-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" class="w-7 h-7 text-zinc-300">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-zinc-400">Tidak ada jadwal</p>
                        <p class="text-xs text-zinc-300 mt-1">Hari ini bebas jadwal mengajar</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden ccard ani d7">
            <div class="px-6 py-5 flex items-center justify-between border-b border-gray-50">
                <div>
                    <h3 class="font-bold text-zinc-900 text-[15px]">KRS Terbaru</h3>
                    <p class="text-[11px] text-zinc-400 mt-0.5">5 transaksi KRS terakhir</p>
                </div>
                <a href="{{ route('admin.krs.index') }}" class="text-xs font-semibold text-zinc-500 hover:text-zinc-900 transition-colors flex items-center gap-1">
                    Lihat Semua
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm dtable">
                    <thead>
                        <tr class="border-b border-zinc-100">
                            <th class="px-6 py-3">Mahasiswa</th>
                            <th class="px-6 py-3">Mata Kuliah</th>
                            <th class="px-6 py-3">SKS</th>
                            <th class="px-6 py-3">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestKRS as $krs)
                            <tr class="border-b border-zinc-50 last:border-0">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-teal-50 text-teal-700 flex items-center justify-center text-xs font-bold flex-shrink-0">
                                            {{ strtoupper(substr($krs->mahasiswa->nama ?? '?', 0, 1)) }}
                                        </div>
                                        <span class="font-semibold text-zinc-800 text-sm">{{ $krs->mahasiswa->nama ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5 text-zinc-600 text-sm">{{ $krs->matakuliah->nama_matakuliah ?? '-' }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="bg-zinc-100 text-zinc-700 border border-zinc-200 rounded-lg px-2.5 py-0.5 text-xs font-bold">
                                        {{ $krs->matakuliah->sks ?? '-' }} SKS
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-zinc-400 text-xs font-mono">{{ $krs->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="flex flex-col items-center justify-center py-14 text-center">
                                        <div class="w-16 h-16 rounded-2xl bg-zinc-50 flex items-center justify-center mb-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" class="w-8 h-8 text-zinc-300">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                            </svg>
                                        </div>
                                        <p class="text-sm font-medium text-zinc-400">Belum ada data KRS</p>
                                        <p class="text-xs text-zinc-300 mt-1">Transaksi akan muncul di sini</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-1 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden ccard ani d8">
            <div class="px-6 py-5 flex items-center justify-between border-b border-gray-50">
                <div>
                    <h3 class="font-bold text-zinc-900 text-[15px]">Peringkat MK</h3>
                    <p class="text-[11px] text-zinc-400 mt-0.5">Top 5 berdasarkan peminat</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-amber-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                    </svg>
                </div>
            </div>
            <div class="p-4 space-y-1.5">
                @forelse($topCourses ?? [] as $index => $course)
                    <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-zinc-50 transition-colors {{ $index === 0 ? 'bg-amber-50/50' : '' }}">
                        <div class="rbadge {{ $index === 0 ? 'bg-amber-100 text-amber-700' : ($index === 1 ? 'bg-zinc-100 text-zinc-500' : ($index === 2 ? 'bg-orange-50 text-orange-600' : 'bg-zinc-50 text-zinc-400')) }}">
                            {{ $index + 1 }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-zinc-800 truncate">{{ $course->nama_matakuliah }}</p>
                            <p class="text-[10px] text-zinc-400 font-mono mt-0.5">{{ $course->kode_matakuliah }}</p>
                        </div>
                        <div class="flex-shrink-0 text-right">
                            <p class="text-sm font-extrabold text-zinc-800">{{ $course->krs_count }}</p>
                            <p class="text-[9px] text-zinc-400 uppercase tracking-wider font-semibold">mhs</p>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-10 text-center">
                        <p class="text-sm text-zinc-400">Belum ada data</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const topCourses = @json($topCourses ?? []);

    if (topCourses.length === 0) return;

    /* ── Data chart ── */
    const labels = topCourses.map(function(c) { return c.nama_matakuliah; });
    const values = topCourses.map(function(c) { return c.krs_count; });

    /* ── Warna gradasi teal (paling gelap → paling terang) ── */
    const barColors = [
        '#0D9488', '#14B8A6', '#2DD4BF', '#5EEAD4', '#99F6E4'
    ];

    const ctx = document.getElementById('topCoursesChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Mahasiswa',
                data: values,
                backgroundColor: barColors.slice(0, values.length),
                borderRadius: 8,
                borderSkipped: false,
                barThickness: 32,
                maxBarThickness: 40
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: { right: 16, left: 4, top: 4, bottom: 4 }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#18181B',
                    titleFont: { family: "'Plus Jakarta Sans', sans-serif", size: 12, weight: '600' },
                    bodyFont: { family: "'Plus Jakarta Sans', sans-serif", size: 11 },
                    padding: 12,
                    cornerRadius: 10,
                    displayColors: false,
                    callbacks: {
                        label: function(ctx) {
                            return ctx.parsed.x + ' mahasiswa mengambil';
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.04)',
                        drawTicks: false
                    },
                    ticks: {
                        font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: '500' },
                        color: '#A1A1AA',
                        padding: 8,
                        stepSize: 1
                    },
                    border: { display: false }
                },
                y: {
                    grid: { display: false },
                    ticks: {
                        font: { family: "'Plus Jakarta Sans', sans-serif", size: 12, weight: '600' },
                        color: '#3F3F46',
                        padding: 8
                    },
                    border: { display: false }
                }
            },
            animation: {
                duration: 800,
                easing: 'easeOutQuart'
            }
        }
    });
});
</script>
@endpush