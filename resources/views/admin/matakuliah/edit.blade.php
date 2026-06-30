@extends('layouts.app')
@section('page-title', 'Edit Mata Kuliah')
@section('breadcrumb', 'Mata Kuliah / Edit')

@section('content')
<div class="max-w-2xl bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="border-b pb-4 mb-4">
        <h3 class="font-semibold text-lg">Edit Mata Kuliah</h3>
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

    <form action="{{ route('admin.matakuliah.update', $matakuliah) }}" method="POST">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Kode Mata Kuliah</label>
                <input type="text" name="kode_matakuliah" value="{{ old('kode_matakuliah', $matakuliah->kode_matakuliah) }}" readonly class="bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-sm w-full">
                <p class="text-xs text-gray-400 mt-1">Kode tidak dapat diubah</p>
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Nama Mata Kuliah</label>
                <input type="text" name="nama_matakuliah" value="{{ old('nama_matakuliah', $matakuliah->nama_matakuliah) }}" class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                @error('nama_matakuliah') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">SKS</label>
                <select name="sks" class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @for($i=1;$i<=6;$i++)
                        <option value="{{ $i }}" {{ old('sks', $matakuliah->sks) == $i ? 'selected' : '' }}>{{ $i }} SKS</option>
                    @endfor
                </select>
                @error('sks') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="flex gap-3 justify-end mt-6 pt-4 border-t">
            <a href="{{ route('admin.matakuliah.index') }}" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg">Batal</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Update Data</button>
        </div>
    </form>
</div>
@endsection

