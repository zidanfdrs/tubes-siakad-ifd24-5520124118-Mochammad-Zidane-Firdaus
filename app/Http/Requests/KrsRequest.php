<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KrsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'mahasiswa';
    }

    public function rules(): array
    {
        $npm = auth()->user()->npm;

        return [
            'kode_matakuliah' => [
                'required',
                'string',
                'exists:matakuliah,kode_matakuliah',
                "unique:krs,kode_matakuliah,NULL,id,npm,$npm",
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_matakuliah.required' => 'Mata kuliah harus dipilih.',
            'kode_matakuliah.exists' => 'Mata kuliah tidak ditemukan.',
            'kode_matakuliah.unique' => 'Anda sudah mengambil mata kuliah ini.',
        ];
    }
}
