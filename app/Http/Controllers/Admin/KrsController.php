<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KrsController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        $mahasiswaId = request('mahasiswa_id');

        $krs = Krs::with('mahasiswa', 'matakuliah')
            ->when($mahasiswaId, function ($query) use ($mahasiswaId) {
                $query->where('npm', $mahasiswaId);
            })
            ->paginate(15);

        $totalKRSAktif = Krs::count();
        $totalMahasiswaMendaftar = Krs::distinct('npm')->count('npm');
        $totalSKSKeseluruhan = Krs::with('matakuliah')->get()->sum(fn($k) => $k->matakuliah->sks ?? 0);

        return view('admin.krs.index', compact('krs', 'mahasiswas', 'totalKRSAktif', 'totalMahasiswaMendaftar', 'totalSKSKeseluruhan'));
    }

    public function create()
    {
        $mahasiswas = Mahasiswa::all();
        $matakuliah = MataKuliah::all();
        return view('admin.krs.create', compact('mahasiswas', 'matakuliah'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'npm' => ['required', 'exists:mahasiswa,npm'],
            'kode_matakuliah' => [
                'required', 'string', 'exists:matakuliah,kode_matakuliah',
                Rule::unique('krs')->where(function ($query) use ($request) {
                    return $query->where('npm', $request->input('npm'));
                }),
            ],
        ]);

        Krs::create($data);
        return redirect()->route('admin.krs.index')->with('success', 'KRS berhasil ditambahkan.');
    }

    public function edit(Krs $krs)
    {
        $mahasiswas = Mahasiswa::all();
        $matakuliah = MataKuliah::all();
        return view('admin.krs.edit', compact('krs', 'mahasiswas', 'matakuliah'));
    }

    public function update(Request $request, Krs $krs)
    {
        $data = $request->validate([
            'npm' => ['required', 'exists:mahasiswa,npm'],
            'kode_matakuliah' => [
                'required', 'string', 'exists:matakuliah,kode_matakuliah',
                Rule::unique('krs')->ignore($krs->id)->where(function ($query) use ($request) {
                    return $query->where('npm', $request->input('npm'));
                }),
            ],
        ]);

        $krs->update($data);
        return redirect()->route('admin.krs.index')->with('success', 'KRS berhasil diperbarui.');
    }

    public function destroy(Krs $krs)
    {
        $krs->delete();
        return redirect()->route('admin.krs.index')->with('success', 'KRS berhasil dihapus.');
    }
}
