<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use App\Http\Requests\MataKuliahRequest;

class MataKuliahController extends Controller
{
    public function index()
    {
        $search = request('search');
        $matakuliah = MataKuliah::withCount('krs')
            ->when($search, function ($query) use ($search) {
                $query->where('kode_matakuliah', 'like', "%$search%")
                      ->orWhere('nama_matakuliah', 'like', "%$search%");
            })
            ->paginate(10);

        return view('admin.matakuliah.index', compact('matakuliah'));
    }

    public function create()
    {
        return view('admin.matakuliah.create');
    }

    public function store(MataKuliahRequest $request)
    {
        MataKuliah::create($request->validated());
        return redirect()->route('admin.matakuliah.index')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(MataKuliah $matakuliah)
    {
        return view('admin.matakuliah.edit', compact('matakuliah'));
    }

    public function update(MataKuliahRequest $request, MataKuliah $matakuliah)
    {
        $matakuliah->update($request->validated());
        return redirect()->route('admin.matakuliah.index')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $matakuliah)
    {
        $matakuliah->delete();
        return redirect()->route('admin.matakuliah.index')->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
