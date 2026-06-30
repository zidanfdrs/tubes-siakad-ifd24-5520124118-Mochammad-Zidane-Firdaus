@extends('layouts.app')
@section('page-title', 'Jadwal Perkuliahan')
@section('breadcrumb', 'Jadwal / Perkuliahan')

@section('content')
<div class="mb-8">
    <div class="bg-gradient-to-r from-violet-600 to-indigo-700 rounded-2xl p-6 sm:p-8 text-white shadow-lg relative overflow-hidden">
        <div class="absolute -right-10 -top-10 opacity-10">
            <svg class="w-64 h-64" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
        <div class="relative z-10">
            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">Jadwal Kuliah Mingguan</h2>
            <p class="text-indigo-100 mt-2 max-w-xl text-sm sm:text-base">Ini adalah jadwal rutin perkuliahan Anda berdasarkan Kartu Rencana Studi (KRS) yang aktif pada semester ini.</p>
        </div>
    </div>
</div>

@php 
    $grouped = $jadwals->groupBy('hari'); 
    $dayOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    $sortedGrouped = $grouped->sortBy(function($items, $key) use ($dayOrder) {
        return array_search($key, $dayOrder);
    });
@endphp

@if($jadwals->isEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
        <div class="w-20 h-20 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4 text-indigo-400">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-1">Jadwal Kosong</h3>
        <p class="text-gray-500 max-w-md mx-auto">Anda belum memiliki jadwal perkuliahan. Pastikan Anda telah mengambil mata kuliah pada halaman KRS.</p>
        <a href="{{ route('mahasiswa.krs.index') }}" class="mt-6 inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2.5 rounded-xl transition-colors">
            Menuju KRS
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
        </a>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-start">
        @foreach($sortedGrouped as $day => $items)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                <div class="bg-zinc-50/80 px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full {{ $day == 'Senin' ? 'bg-rose-500' : ($day == 'Selasa' ? 'bg-orange-500' : ($day == 'Rabu' ? 'bg-amber-500' : ($day == 'Kamis' ? 'bg-emerald-500' : ($day == 'Jumat' ? 'bg-cyan-500' : 'bg-blue-500')))) }} shadow-sm"></span>
                        {{ $day }}
                    </h3>
                    <span class="text-xs font-semibold text-gray-500 bg-white border border-gray-200 px-2 py-1 rounded-lg shadow-sm">{{ $items->count() }} Kelas</span>
                </div>
                
                <div class="p-5 space-y-5 relative">
                    {{-- Vertical connecting line --}}
                    @if($items->count() > 1)
                    <div class="absolute left-[33px] top-8 bottom-12 w-0.5 bg-gray-100 z-0"></div>
                    @endif

                    @foreach($items->sortBy('jam_mulai') as $jadwal)
                        <div class="relative z-10 flex gap-4 group">
                            {{-- Time Badge --}}
                            <div class="flex-shrink-0 flex flex-col items-center">
                                <div class="bg-indigo-50 border border-indigo-100 text-indigo-700 font-bold font-mono text-xs px-2 py-1.5 rounded-lg shadow-sm group-hover:bg-indigo-600 group-hover:text-white group-hover:border-indigo-600 transition-colors w-14 text-center">
                                    {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
                                </div>
                            </div>
                            
                            {{-- Course Details --}}
                            <div class="flex-1 bg-white border border-gray-100 rounded-xl p-3 shadow-sm group-hover:border-indigo-200 group-hover:ring-1 group-hover:ring-indigo-100 transition-all">
                                <div class="flex justify-between items-start gap-2">
                                    <div class="font-semibold text-gray-900 leading-tight mb-1">
                                        {{ $jadwal->matakuliah->nama_matakuliah ?? '-' }}
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 mb-2">
                                    <span class="inline-flex items-center gap-1 bg-zinc-100 text-zinc-600 px-2 py-0.5 rounded-md text-[11px] font-medium font-mono">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3 h-3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-16.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-16.25v16.25" /></svg>
                                        {{ $jadwal->matakuliah->kode_matakuliah ?? '-' }}
                                    </span>
                                    <span class="inline-flex bg-blue-50 text-blue-700 px-2 py-0.5 rounded-md text-[11px] font-semibold">
                                        Kelas {{ $jadwal->kelas }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 text-xs text-gray-500 pt-2 border-t border-gray-50">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-gray-400">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                    <span class="truncate">{{ $jadwal->dosen->nama ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endif

@endsection

