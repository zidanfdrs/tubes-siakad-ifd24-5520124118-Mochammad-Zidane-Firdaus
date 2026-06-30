@extends('layouts.app')
@section('page-title', 'Dashboard Mahasiswa')
@section('breadcrumb', 'Beranda / Dashboard')

@section('content')
<div class="bg-gradient-to-r from-indigo-600 to-indigo-800 rounded-xl p-6 mb-6 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold">Selamat datang, {{ auth()->user()->name }}</h2>
            <p class="text-indigo-200 mt-1">NPM: {{ auth()->user()->npm }} • Semester Ganjil 2024/2025</p>
            @if($dosenWali)
            <div class="mt-4 bg-indigo-900/30 inline-block px-4 py-2 rounded-lg border border-indigo-500/30">
                <p class="text-xs text-indigo-200 uppercase tracking-wider">Dosen Wali</p>
                <p class="font-medium mt-0.5">{{ $dosenWali->nama }} <span class="text-indigo-300 text-sm">({{ $dosenWali->nidn }})</span></p>
            </div>
            @endif
        </div>
        <div class="opacity-20 hidden sm:block">
            <svg class="w-24 h-24" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-16.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-16.25v16.25" /></svg>
        </div>
        <div>
            <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Mata Kuliah Diambil</p>
            <p class="text-2xl font-bold text-gray-900">{{ $krsCount ?? 0 }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Progress SKS</p>
                <p class="text-2xl font-bold text-gray-900">{{ $totalSKS ?? 0 }}<span class="text-sm font-normal text-gray-400"> / 24 SKS</span></p>
            </div>
            <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
            </div>
        </div>
        <div class="w-full bg-gray-100 rounded-full h-2 mt-3">
            <div class="bg-indigo-600 h-2 rounded-full transition-all duration-500" style="width: {{ min((($totalSKS ?? 0)/24)*100, 100) }}%"></div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-4 border-b flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-gray-900">KRS Saya</h3>
                <p class="text-sm text-gray-500">Mata kuliah yang sedang diambil</p>
            </div>
            <a href="{{ route('mahasiswa.krs.index') }}" class="text-indigo-600 text-sm font-medium hover:underline">Kelola KRS →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-indigo-50 text-indigo-700 font-semibold text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Kode MK</th>
                        <th class="px-4 py-3">Nama Mata Kuliah</th>
                        <th class="px-4 py-3 text-center">SKS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($krsList as $item)
                        <tr class="border-b last:border-b-0 hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 font-mono text-xs">{{ $item->matakuliah->kode_matakuliah }}</td>
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $item->matakuliah->nama_matakuliah }}</td>
                            <td class="px-4 py-3 text-center"><span class="bg-blue-100 text-blue-700 rounded-full px-2.5 py-0.5 text-xs font-semibold">{{ $item->matakuliah->sks }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3">
                            <div class="text-center py-12">
                                <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9-4 9 4"/></svg>
                                <p class="text-gray-400 mt-2">Belum ada KRS aktif</p>
                            </div>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Jadwal Hari Ini --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 flex flex-col">
        <div class="p-4 border-b flex items-center justify-between bg-zinc-50 rounded-t-xl">
            <div>
                <h3 class="font-semibold text-gray-900">Jadwal Hari Ini</h3>
                <p class="text-xs text-gray-500">{{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}</p>
            </div>
            <div class="bg-white border border-zinc-200 w-8 h-8 rounded-lg flex items-center justify-center text-zinc-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            </div>
        </div>
        <div class="p-4 flex-1 overflow-y-auto max-h-[300px]">
            <div class="space-y-3">
                @forelse($todayJadwals as $jadwal)
                    <div class="border border-zinc-100 rounded-lg p-3 hover:bg-zinc-50 transition-colors border-l-4 border-l-indigo-500">
                        <div class="flex justify-between items-start mb-1">
                            <div class="font-semibold text-sm text-gray-800">{{ $jadwal->matakuliah->nama_matakuliah }}</div>
                            <div class="text-xs font-mono bg-zinc-100 text-zinc-700 px-1.5 py-0.5 rounded border border-zinc-200">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}</div>
                        </div>
                        <div class="text-xs text-gray-500 flex items-center gap-1.5 mt-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                            {{ $jadwal->dosen->nama ?? '-' }}
                        </div>
                        <div class="text-xs text-gray-500 flex items-center gap-1.5 mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                            Kelas {{ $jadwal->kelas }}
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <p class="text-sm text-gray-400">Tidak ada jadwal kuliah hari ini.</p>
                        <p class="text-xs text-gray-300 mt-1">Gunakan waktu ini untuk belajar mandiri!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
    <a href="{{ route('mahasiswa.jadwal.index') }}" class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <div>
            <div class="font-semibold">Lihat Jadwal</div>
            <div class="text-sm text-gray-500">Jadwal perkuliahan Anda</div>
        </div>
    </a>

    <a href="{{ route('mahasiswa.krs.index') }}" class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        </div>
        <div>
            <div class="font-semibold">Ambil KRS</div>
            <div class="text-sm text-gray-500">Tambah atau hapus mata kuliah</div>
        </div>
    </a>
</div>
@endsection
