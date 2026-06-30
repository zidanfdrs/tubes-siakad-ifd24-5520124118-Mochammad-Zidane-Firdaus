@extends('layouts.app')
@section('page-title', 'Pengaturan Profil')
@section('breadcrumb', 'Pengaturan / Profil')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-zinc-100 overflow-hidden">
        <div class="border-b border-zinc-100 bg-zinc-50/50 px-6 py-5">
            <h2 class="text-lg font-bold text-zinc-900">Informasi Profil</h2>
            <p class="text-sm text-zinc-500 mt-1">Perbarui informasi profil dan alamat email akun Anda.</p>
        </div>

        @if(session('success'))
            <div class="mx-6 mt-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex gap-3 items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('mahasiswa.settings.update') }}" method="POST" class="p-6 space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 gap-6">
                <!-- Nama -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-zinc-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full rounded-xl border-zinc-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-colors text-sm px-4 py-2.5">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-zinc-700 mb-1.5">Alamat Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full rounded-xl border-zinc-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-colors text-sm px-4 py-2.5">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="h-px bg-zinc-100 my-4"></div>
                
                <div>
                    <h3 class="text-md font-bold text-zinc-900">Ubah Kata Sandi</h3>
                    <p class="text-sm text-zinc-500 mt-1 mb-4">Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman. (Kosongkan jika tidak ingin mengubah password)</p>
                </div>

                <!-- Password Baru -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-zinc-700 mb-1.5">Kata Sandi Baru</label>
                    <input type="password" name="password" id="password" class="w-full rounded-xl border-zinc-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-colors text-sm px-4 py-2.5">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-zinc-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="w-full rounded-xl border-zinc-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-colors text-sm px-4 py-2.5">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-zinc-100 mt-8">
                <a href="{{ route('mahasiswa.dashboard') }}" class="px-5 py-2.5 text-sm font-medium text-zinc-600 hover:text-zinc-800 hover:bg-zinc-100 rounded-xl transition-colors">Batal</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm px-6 py-2.5 rounded-xl shadow-sm hover:shadow transition-all">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
