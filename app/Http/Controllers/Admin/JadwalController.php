<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Http\Requests\JadwalRequest;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::with('matakuliah', 'dosen')->paginate(10);
        return view('admin.jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $dosens = Dosen::all();
        $matakuliah = MataKuliah::all();
        return view('admin.jadwal.create', compact('dosens', 'matakuliah'));
    }

    public function store(JadwalRequest $request)
    {
        Jadwal::create($request->validated());
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        $dosens = Dosen::all();
        $matakuliah = MataKuliah::all();
        return view('admin.jadwal.edit', compact('jadwal', 'dosens', 'matakuliah'));
    }

    public function update(JadwalRequest $request, Jadwal $jadwal)
    {
        $jadwal->update($request->validated());
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
