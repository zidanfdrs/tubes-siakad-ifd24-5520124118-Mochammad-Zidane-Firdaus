@extends('layouts.app')
@section('page-title', 'Data KRS Mahasiswa')
@section('breadcrumb', 'KRS / Data')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <p class="text-xs text-gray-500 uppercase tracking-wider">Total KRS Aktif</p>
        <p class="text-2xl font-bold">{{ $totalKRSAktif ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <p class="text-xs text-gray-500 uppercase tracking-wider">Total Mahasiswa Mendaftar</p>
        <p class="text-2xl font-bold">{{ $totalMahasiswaMendaftar ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <p class="text-xs text-gray-500 uppercase tracking-wider">Total SKS Keseluruhan</p>
        <p class="text-2xl font-bold">{{ $totalSKSKeseluruhan ?? 0 }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b flex items-center justify-between">
        <div>
            <h3 class="font-semibold text-gray-900">Data KRS</h3>
            <p class="text-sm text-gray-500">Filter dan kelola entri KRS</p>
        </div>
        <div class="flex items-center gap-3">
        <form method="GET" class="flex items-center gap-2">
            <div class="relative">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-zinc-400 pointer-events-none" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
                <select name="mahasiswa_id" onchange="this.form.submit()" class="pl-9 pr-8 py-2 border border-zinc-300 rounded-lg text-sm bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition cursor-pointer">
                    <option value="">Semua Mahasiswa</option>
                    @foreach($mahasiswas as $m)
                        <option value="{{ $m->npm }}" {{ request('mahasiswa_id') == $m->npm ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
            </div>
        </form>
        <a href="{{ route('admin.krs.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap">+ Tambah KRS</a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-indigo-50 text-indigo-700 font-semibold text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama Mahasiswa</th>
                    <th class="px-4 py-3">NPM</th>
                    <th class="px-4 py-3">Mata Kuliah</th>
                    <th class="px-4 py-3">Kode MK</th>
                    <th class="px-4 py-3">SKS</th>
                    <th class="px-4 py-3">Tanggal Ambil</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($krs as $item)
                    <tr class="border-b last:border-b-0">
                        <td class="px-4 py-3">{{ $loop->iteration + (($krs->currentPage()-1) * $krs->perPage()) }}</td>
                        <td class="px-4 py-3">{{ $item->mahasiswa->nama ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $item->mahasiswa->npm ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $item->matakuliah->nama_matakuliah ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $item->matakuliah->kode_matakuliah ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $item->matakuliah->sks ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.krs.edit', $item) }}" class="text-indigo-600 hover:underline mr-3">Edit</a>
                            <form action="{{ route('admin.krs.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">
                        <div class="text-center py-12">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 text-gray-200 mx-auto mb-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                            <p class="text-gray-400 mt-2">Belum ada data KRS</p>
                        </div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $krs->links() }}
    </div>
</div>
@endsection
