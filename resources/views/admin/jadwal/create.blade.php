@extends('layouts.app')
@section('page-title', 'Tambah Jadwal')
@section('breadcrumb', 'Jadwal / Tambah Baru')

@section('content')
<div class="max-w-2xl bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="border-b pb-4 mb-4">
        <h3 class="font-semibold text-lg">Tambah Jadwal</h3>
    </div>

    <a href="#" onclick="history.back(); return false;" class="text-sm text-gray-500 hover:underline mb-4 inline-block">← Kembali</a>

    @if($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-3">
            <ul class="text-red-600 text-sm list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.jadwal.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Mata Kuliah</label>
                <select name="kode_matakuliah" class="border border-zinc-300 rounded-lg px-3 py-2 text-sm w-full bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition cursor-pointer">
                    <option value="">-- Pilih Mata Kuliah --</option>
                    @foreach($matakuliah as $mk)
                        <option value="{{ $mk->kode_matakuliah }}" {{ old('kode_matakuliah') == $mk->kode_matakuliah ? 'selected' : '' }}>{{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }}</option>
                    @endforeach
                </select>
                @error('kode_matakuliah') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Dosen Pengajar</label>
                <select name="nidn" class="border border-zinc-300 rounded-lg px-3 py-2 text-sm w-full bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition cursor-pointer">
                    <option value="">-- Pilih Dosen --</option>
                    @foreach($dosens as $dosen)
                        <option value="{{ $dosen->nidn }}" {{ old('nidn') == $dosen->nidn ? 'selected' : '' }}>{{ $dosen->nidn }} - {{ $dosen->nama }}</option>
                    @endforeach
                </select>
                @error('nidn') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Kelas</label>
                <select name="kelas" class="border border-zinc-300 rounded-lg px-3 py-2 text-sm w-full bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition cursor-pointer">
                    <option value="A" {{ old('kelas') == 'A' ? 'selected' : '' }}>Kelas A</option>
                    <option value="B" {{ old('kelas') == 'B' ? 'selected' : '' }}>Kelas B</option>
                    <option value="C" {{ old('kelas') == 'C' ? 'selected' : '' }}>Kelas C</option>
                    <option value="D" {{ old('kelas') == 'D' ? 'selected' : '' }}>Kelas D</option>
                </select>
                @error('kelas') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Hari</label>
                <select name="hari" class="border border-zinc-300 rounded-lg px-3 py-2 text-sm w-full bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition cursor-pointer">
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                        <option value="{{ $hari }}" {{ old('hari') == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                    @endforeach
                </select>
                @error('hari') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Jam Mulai</label>
                <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}" class="border border-zinc-300 rounded-lg px-3 py-2 text-sm w-full bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition cursor-pointer">
                @error('jam_mulai') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="flex gap-3 justify-end mt-6 pt-4 border-t">
            <a href="{{ route('admin.jadwal.index') }}" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg">Batal</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Simpan Data</button>
        </div>
    </form>
</div>
@endsection

