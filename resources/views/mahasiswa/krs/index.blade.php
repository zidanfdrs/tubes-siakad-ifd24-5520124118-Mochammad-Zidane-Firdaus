@extends('layouts.app')
@section('page-title', 'Kartu Rencana Studi')
@section('breadcrumb', 'KRS / Aktif')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Tabel KRS Aktif --}}
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-gray-900">KRS Aktif</h3>
                <p class="text-sm text-gray-500">Daftar mata kuliah yang sedang diambil</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('mahasiswa.krs.export') }}" target="_blank"
                   class="inline-flex items-center gap-1.5 bg-zinc-900 hover:bg-zinc-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    Export PDF
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 text-zinc-600 font-semibold text-xs uppercase tracking-wider border-b border-zinc-100">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Kode MK</th>
                        <th class="px-4 py-3">Nama Mata Kuliah</th>
                        <th class="px-4 py-3">SKS</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($krsList as $item)
                        <tr class="border-b border-gray-100 last:border-b-0 hover:bg-zinc-50/60 transition-colors">
                            <td class="px-4 py-3 text-gray-500">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3">
                                <span class="font-mono text-xs bg-zinc-100 text-zinc-700 border border-zinc-200 px-2 py-0.5 rounded-md">{{ $item->matakuliah->kode_matakuliah }}</span>
                            </td>
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $item->matakuliah->nama_matakuliah }}</td>
                            <td class="px-4 py-3">
                                <span class="bg-zinc-100 text-zinc-700 border border-zinc-200 rounded-full px-2.5 py-0.5 text-xs font-semibold">{{ $item->matakuliah->sks }} SKS</span>
                            </td>
                            <td class="px-4 py-3">
                                <form action="{{ route('mahasiswa.krs.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus KRS ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="text-xs text-red-500 hover:text-red-700 hover:underline transition-colors font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">
                            <div class="text-center py-14">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 text-gray-200 mx-auto mb-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-16.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-16.25v16.25" />
                                </svg>
                                <p class="text-gray-400 text-sm font-medium">Belum ada KRS yang diambil</p>
                                <p class="text-gray-300 text-xs mt-1">Tambahkan mata kuliah dari panel sebelah kanan</p>
                            </div>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer total SKS --}}
        <div class="bg-zinc-50 border-t border-zinc-100 px-5 py-3 flex items-center justify-between">
            <span class="text-xs text-gray-500">{{ $krsList->count() }} mata kuliah terdaftar</span>
            <div class="flex items-center gap-2">
                <span class="text-xs text-gray-500">Total SKS:</span>
                <span class="font-bold text-gray-900 text-sm">{{ $totalSKS ?? 0 }}</span>
                <span class="text-xs text-gray-400">/ 24 SKS</span>
                {{-- Progress bar --}}
                <div class="w-24 h-1.5 bg-zinc-200 rounded-full overflow-hidden ml-1">
                    <div class="h-full bg-zinc-700 rounded-full transition-all"
                         style="width: {{ min((($totalSKS ?? 0) / 24) * 100, 100) }}%"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Panel Tambah KRS --}}
    <div class="sticky top-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-900">Tambah Mata Kuliah</h3>
                <p class="text-xs text-gray-400 mt-0.5">Pilih mata kuliah untuk KRS semester ini</p>
            </div>

            <div class="p-5">
                <form action="{{ route('mahasiswa.krs.store') }}" method="POST">
                    @csrf
                    <div>
                        <label class="text-sm font-medium text-gray-700 mb-1.5 block">Mata Kuliah Tersedia</label>

                        {{-- Custom select wrapper --}}
                        <div class="relative">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"
                                 class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-zinc-400 pointer-events-none">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-16.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-16.25v16.25" />
                            </svg>
                            <select name="kode_matakuliah"
                                    class="w-full pl-9 pr-9 py-2.5 border border-zinc-300 rounded-lg text-sm bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition cursor-pointer">
                                <option value="" disabled selected>— Pilih Mata Kuliah —</option>
                                @foreach($availableMatakuliah as $mk)
                                    <option value="{{ $mk->kode_matakuliah }}">
                                        {{ $mk->kode_matakuliah }} — {{ $mk->nama_matakuliah }} ({{ $mk->sks }} SKS)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Info box --}}
                    <div class="mt-4 bg-zinc-50 border border-zinc-200 rounded-lg p-3 text-xs text-zinc-600 flex gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 shrink-0 text-zinc-400 mt-0.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>
                        Pastikan mata kuliah yang dipilih sesuai dengan jadwal yang tersedia
                    </div>

                    {{-- Warning SKS hampir penuh --}}
                    @if(($totalSKS ?? 0) >= 20)
                        <div class="mt-3 bg-amber-50 border border-amber-200 text-amber-800 rounded-lg px-4 py-3 text-xs flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>
                            Batas maksimal 24 SKS hampir tercapai!
                        </div>
                    @endif

                    <button type="submit"
                            class="mt-4 w-full bg-zinc-900 hover:bg-zinc-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors">
                        Ambil Mata Kuliah
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
