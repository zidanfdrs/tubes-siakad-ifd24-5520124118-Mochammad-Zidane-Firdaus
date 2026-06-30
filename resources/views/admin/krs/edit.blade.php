@extends('layouts.app')
@section('page-title', 'Edit KRS')
@section('breadcrumb', 'KRS / Edit')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <h3 class="font-semibold text-lg mb-4">Edit KRS</h3>

    <a href="#" onclick="history.back(); return false;" class="text-sm text-gray-500 hover:underline mb-4 inline-block">← Kembali</a>

    @if($errors->any())
        <div class="mb-4 text-red-600">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('admin.krs.update', $krs) }}" method="POST">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-gray-600">Mahasiswa</label>
                <select name="npm" class="w-full border border-zinc-300 rounded-lg px-3 py-2 text-sm bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition cursor-pointer mt-1">
                    <option value="">Pilih Mahasiswa</option>
                    @foreach($mahasiswas as $m)
                        <option value="{{ $m->npm }}" {{ (old('npm') ?? $krs->npm) == $m->npm ? 'selected' : '' }}>{{ $m->nama }} ({{ $m->npm }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm text-gray-600">Mata Kuliah</label>
                <select name="kode_matakuliah" class="w-full border border-zinc-300 rounded-lg px-3 py-2 text-sm bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 transition cursor-pointer mt-1">
                    <option value="">Pilih Mata Kuliah</option>
                    @foreach($matakuliah as $mk)
                        <option value="{{ $mk->kode_matakuliah }}" {{ (old('kode_matakuliah') ?? $krs->kode_matakuliah) == $mk->kode_matakuliah ? 'selected' : '' }}>{{ $mk->nama_matakuliah }} ({{ $mk->kode_matakuliah }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Simpan Perubahan</button>
            <a href="{{ route('admin.krs.index') }}" class="ml-2 text-gray-600">Batal</a>
        </div>
    </form>
</div>
@endsection
