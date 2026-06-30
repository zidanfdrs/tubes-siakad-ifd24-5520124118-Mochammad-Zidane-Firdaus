@extends('layouts.app')
@section('page-title', 'Edit Jadwal')
@section('breadcrumb', 'Jadwal / Edit')

@section('content')
<div class="max-w-2xl bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="border-b pb-4 mb-4">
        <h3 class="font-semibold text-lg">Edit Jadwal</h3>
    </div>

    <a href="#" onclick="history.back(); return false;" class="text-sm text-gray-500 hover:underline mb-4 inline-block">← Kembali</a>

    <form action="{{ route('admin.jadwal.update', $jadwal) }}" method="POST">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Mata Kuliah</label>
                <select name="kode_matakuliah" class="border border-zinc-300 rounded-lg px-3 py-2 text-sm w-full bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition cursor-pointer">
                    @foreach($matakuliah as $mk)
                        <option value="{{ $mk->kode_matakuliah }}" {{ old('kode_matakuliah', $jadwal->kode_matakuliah) == $mk->kode_matakuliah ? 'selected' : '' }}>{{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }}</option>
                    @endforeach
                </select>
                @error('kode_matakuliah') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Dosen Pengajar</label>
                <select name="nidn" class="border border-zinc-300 rounded-lg px-3 py-2 text-sm w-full bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition cursor-pointer">
                    @foreach($dosens as $dosen)
                        <option value="{{ $dosen->nidn }}" {{ old('nidn', $jadwal->nidn) == $dosen->nidn ? 'selected' : '' }}>{{ $dosen->nidn }} - {{ $dosen->nama }}</option>
                    @endforeach
                </select>
                @error('nidn') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Kelas</label>
                <select name="kelas" class="border border-zinc-300 rounded-lg px-3 py-2 text-sm w-full bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition cursor-pointer">
                    <option value="A" {{ old('kelas', $jadwal->kelas) == 'A' ? 'selected' : '' }}>Kelas A</option>
                    <option value="B" {{ old('kelas', $jadwal->kelas) == 'B' ? 'selected' : '' }}>Kelas B</option>
                    <option value="C" {{ old('kelas', $jadwal->kelas) == 'C' ? 'selected' : '' }}>Kelas C</option>
                    <option value="D" {{ old('kelas', $jadwal->kelas) == 'D' ? 'selected' : '' }}>Kelas D</option>
                </select>
                @error('kelas') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Hari</label>
                <select name="hari" class="border border-zinc-300 rounded-lg px-3 py-2 text-sm w-full bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition cursor-pointer">
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                        <option value="{{ $hari }}" {{ old('hari', $jadwal->hari) == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                    @endforeach
                </select>
                @error('hari') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Jam Mulai</label>
                <input type="time" name="jam_mulai" value="{{ old('jam_mulai', $jadwal->jam_mulai?->format('H:i')) }}" class="border border-zinc-300 rounded-lg px-3 py-2 text-sm w-full bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition cursor-pointer">
                @error('jam_mulai') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="flex gap-3 justify-end mt-6 pt-4 border-t">
            <a href="{{ route('admin.jadwal.index') }}" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg">Batal</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Update Data</button>
        </div>
    </form>
</div>
@endsection
