<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'kode_matakuliah' => ['required', 'string', 'exists:matakuliah,kode_matakuliah'],
            'nidn' => ['required', 'string', 'exists:dosen,nidn'],
            'kelas' => ['required', 'string', 'size:1'],
            'hari' => ['required', 'string', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam_mulai' => ['required', 'date_format:H:i'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_matakuliah.required' => 'Mata kuliah harus dipilih.',
            'kode_matakuliah.exists' => 'Mata kuliah tidak ditemukan.',
            'nidn.required' => 'Dosen harus dipilih.',
            'nidn.exists' => 'Dosen tidak ditemukan.',
            'kelas.required' => 'Kelas harus diisi.',
            'kelas.size' => 'Kelas harus 1 karakter.',
            'hari.required' => 'Hari harus dipilih.',
            'hari.in' => 'Hari tidak valid.',
            'jam_mulai.required' => 'Jam mulai harus diisi.',
            'jam_mulai.date_format' => 'Format jam harus HH:MM.',
        ];
    }
}
