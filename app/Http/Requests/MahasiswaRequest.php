<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        $npm = $this->route('mahasiswa')?->npm;

        return [
            'npm' => ['required', 'string', 'size:10', Rule::unique('mahasiswa', 'npm')->ignore($npm, 'npm')],
            'nidn' => ['required', 'string', 'exists:dosen,nidn'],
            'nama' => ['required', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'npm.required' => 'NPM harus diisi.',
            'npm.size' => 'NPM harus 10 digit.',
            'npm.unique' => 'NPM sudah terdaftar.',
            'nidn.required' => 'NIDN dosen wali harus diisi.',
            'nidn.exists' => 'NIDN dosen tidak ditemukan.',
            'nama.required' => 'Nama harus diisi.',
            'nama.max' => 'Nama maksimal 50 karakter.',
        ];
    }
}
