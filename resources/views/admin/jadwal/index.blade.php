@extends('layouts.app')
@section('page-title', 'Jadwal Perkuliahan')
@section('breadcrumb', 'Jadwal / Daftar')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-semibold">Jadwal Perkuliahan</h2>
        <p class="text-sm text-gray-500">Kelola jadwal perkuliahan</p>
    </div>
    <div>
        <a href="{{ route('admin.jadwal.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Tambah Jadwal</a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-indigo-50 text-indigo-700 font-semibold text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Mata Kuliah</th>
                    <th class="px-4 py-3">Dosen</th>
                    <th class="px-4 py-3">Kelas</th>
                    <th class="px-4 py-3">Hari</th>
                    <th class="px-4 py-3">Jam</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $jadwal)
                    <tr class="border-b last:border-b-0">
                        <td class="px-4 py-3">{{ $loop->iteration + (($jadwals->currentPage()-1) * $jadwals->perPage()) }}</td>
                        <td class="px-4 py-3">{{ $jadwal->matakuliah->nama_matakuliah ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $jadwal->dosen->nama ?? '-' }}</td>
                        <td class="px-4 py-3">Kelas {{ $jadwal->kelas }}</td>
                        <td class="px-4 py-3">
                            <span class="bg-zinc-100 text-zinc-700 border border-zinc-200/80 text-xs px-2.5 py-0.5 rounded-md font-medium">{{ $jadwal->hari }}</span>
                        </td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} WIB</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.jadwal.edit', $jadwal) }}" class="text-indigo-600 hover:underline mr-3">Edit</a>
                            <form action="{{ route('admin.jadwal.destroy', $jadwal) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9-4 9 4"/></svg>
                            <p class="text-gray-400 mt-2">Belum ada data jadwal</p>
                            <a href="{{ route('admin.jadwal.create') }}" class="inline-block mt-3 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm">Tambah Jadwal Pertama</a>
                        </div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $jadwals->links() }}
    </div>
</div>
@endsection
