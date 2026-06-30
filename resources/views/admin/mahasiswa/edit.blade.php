@extends('layouts.app')
@section('page-title', 'Edit Mahasiswa')
@section('breadcrumb', 'Data Mahasiswa / Edit')

@section('content')
<div class="max-w-2xl bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="border-b pb-4 mb-4">
        <h3 class="font-semibold text-lg">Edit Data Mahasiswa</h3>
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

    <form action="{{ route('admin.mahasiswa.update', $mahasiswa) }}" method="POST">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">NPM</label>
                <input type="text" name="npm" value="{{ old('npm', $mahasiswa->npm) }}" readonly class="bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-sm w-full">
                <p class="text-xs text-gray-400 mt-1">NPM tidak dapat diubah</p>
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" class="border border-zinc-300 rounded-lg px-3 py-2 text-sm w-full bg-white focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition">
                @error('nama') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Dosen Wali</label>
                <select name="nidn" class="border border-zinc-300 rounded-lg px-3 py-2 text-sm w-full bg-white focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition">
                    <option value="">-- Pilih Dosen Wali --</option>
                    @foreach($dosens as $dosen)
                        <option value="{{ $dosen->nidn }}" {{ old('nidn', $mahasiswa->nidn) == $dosen->nidn ? 'selected' : '' }}>{{ $dosen->nidn }} - {{ $dosen->nama }}</option>
                    @endforeach
                </select>
                @error('nidn') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="flex gap-3 justify-end mt-6 pt-4 border-t">
            <a href="{{ route('admin.mahasiswa.index') }}" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg">Batal</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Update Data</button>
        </div>
    </form>
</div>
@endsection

