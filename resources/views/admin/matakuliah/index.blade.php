@extends('layouts.app')
@section('page-title', 'Mata Kuliah')
@section('breadcrumb', 'Mata Kuliah')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-semibold">Mata Kuliah</h2>
        <p class="text-sm text-gray-500">Kelola daftar mata kuliah</p>
    </div>
    <div>
        <a href="{{ route('admin.matakuliah.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Tambah Mata Kuliah</a>
    </div>
</div>

<form method="GET" class="mb-4" id="searchForm">
    <div class="relative">
        <svg class="w-4 h-4 absolute left-3 top-2.5 text-zinc-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.602 10.602Z" />
        </svg>
        <input type="text" name="search" id="searchInput" placeholder="Cari Kode atau Nama Mata Kuliah..." value="{{ request('search') }}"
               oninput="window.liveSearch(this)"
               autocomplete="off"
               class="pl-9 pr-4 py-2 border border-zinc-300 rounded-lg text-sm w-72 bg-white focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition">
    </div>
</form>

<div id="table-container" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-opacity duration-150">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-indigo-50 text-indigo-700 font-semibold text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Kode MK</th>
                    <th class="px-4 py-3">Nama Mata Kuliah</th>
                    <th class="px-4 py-3">SKS</th>
                    <th class="px-4 py-3">Jumlah Peminat</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($matakuliah as $mk)
                    <tr class="border-b last:border-b-0">
                        <td class="px-4 py-3">{{ $loop->iteration + (($matakuliah->currentPage()-1) * $matakuliah->perPage()) }}</td>
                        <td class="px-4 py-3">{{ $mk->kode_matakuliah }}</td>
                        <td class="px-4 py-3">{{ $mk->nama_matakuliah }}</td>
                        <td class="px-4 py-3"><span class="bg-blue-100 text-blue-700 rounded-full px-2 text-xs">{{ $mk->sks }} SKS</span></td>
                        <td class="px-4 py-3">{{ $mk->krs_count ?? 0 }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.matakuliah.edit', $mk) }}" class="text-indigo-600 hover:underline mr-3">Edit</a>
                            <form action="{{ route('admin.matakuliah.destroy', $mk) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9-4 9 4"/></svg>
                            <p class="text-gray-400 mt-2">Belum ada data mata kuliah</p>
                            <a href="{{ route('admin.matakuliah.create') }}" class="inline-block mt-3 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm">Tambah Mata Kuliah Pertama</a>
                        </div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $matakuliah->links() }}
    </div>
</div>
@endsection
