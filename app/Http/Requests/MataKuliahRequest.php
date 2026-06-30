<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MataKuliahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        $kode = $this->route('matakuliah')?->kode_matakuliah;

        return [
            'kode_matakuliah' => ['required', 'string', 'size:8', Rule::unique('matakuliah', 'kode_matakuliah')->ignore($kode, 'kode_matakuliah')],
            'nama_matakuliah' => ['required', 'string', 'max:50'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_matakuliah.required' => 'Kode mata kuliah harus diisi.',
            'kode_matakuliah.size' => 'Kode mata kuliah harus 8 karakter.',
            'kode_matakuliah.unique' => 'Kode mata kuliah sudah terdaftar.',
            'nama_matakuliah.required' => 'Nama mata kuliah harus diisi.',
            'nama_matakuliah.max' => 'Nama maksimal 50 karakter.',
            'sks.required' => 'SKS harus diisi.',
            'sks.integer' => 'SKS harus berupa angka.',
            'sks.min' => 'SKS minimal 1.',
            'sks.max' => 'SKS maksimal 6.',
        ];
    }
}
