<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Http\Requests\DosenRequest;

class DosenController extends Controller
{
    public function index()
    {
        $search = request('search');
        $dosens = Dosen::withCount('jadwal')
            ->when($search, function ($query) use ($search) {
                $query->where('nidn', 'like', "%$search%")
                      ->orWhere('nama', 'like', "%$search%");
            })
            ->paginate(10);

        return view('admin.dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('admin.dosen.create');
    }

    public function store(DosenRequest $request)
    {
        Dosen::create($request->validated());
        return redirect()->route('admin.dosen.index')->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit(Dosen $dosen)
    {
        return view('admin.dosen.edit', compact('dosen'));
    }

    public function update(DosenRequest $request, Dosen $dosen)
    {
        $dosen->update($request->validated());
        return redirect()->route('admin.dosen.index')->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->delete();
        return redirect()->route('admin.dosen.index')->with('success', 'Data dosen berhasil dihapus.');
    }
}
