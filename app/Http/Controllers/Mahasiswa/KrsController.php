<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Krs;
use App\Models\MataKuliah;
use App\Models\Mahasiswa;
use App\Http\Requests\KrsRequest;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class KrsController extends Controller
{
    public function index()
    {
        $mahasiswaData = Mahasiswa::where('npm', Auth::user()->npm ?? '')->with('krs.matakuliah')->first();
        $krsList = $mahasiswaData?->krs ?? collect();
        $totalSKS = $krsList->sum(fn($k) => $k->matakuliah->sks ?? 0);

        // Get available courses (not already enrolled)
        $enrolledKodes = $krsList->pluck('kode_matakuliah')->toArray();
        $availableMatakuliah = MataKuliah::whereNotIn('kode_matakuliah', $enrolledKodes)->get();

        return view('mahasiswa.krs.index', compact('krsList', 'totalSKS', 'availableMatakuliah'));
    }

    public function store(KrsRequest $request)
    {
        $npm = Auth::user()->npm;
        $kodeKuliah = $request->validated('kode_matakuliah');

        Krs::create([
            'npm' => $npm,
            'kode_matakuliah' => $kodeKuliah,
        ]);

        return redirect()->route('mahasiswa.krs.index')->with('success', 'Mata kuliah berhasil diambil.');
    }

    public function destroy(Krs $krs)
    {
        // Ensure mahasiswa can only delete their own KRS
        if ($krs->npm !== Auth::user()->npm) {
            return redirect()->route('mahasiswa.krs.index')->with('error', 'Anda tidak berhak menghapus KRS ini.');
        }

        $krs->delete();
        return redirect()->route('mahasiswa.krs.index')->with('success', 'Mata kuliah berhasil dihapus dari KRS.');
    }

    public function export()
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        $mahasiswa = Mahasiswa::with('krs.matakuliah')
            ->where('npm', $user->npm)
            ->first();

        if (! $mahasiswa) {
            return redirect()->route('mahasiswa.krs.index')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $semester = 'Ganjil 2024/2025';
        $krsList = $mahasiswa->krs;
        $totalSKS = $krsList->sum(fn ($item) => data_get($item, 'matakuliah.sks', 0));

        if (! class_exists(\Barryvdh\DomPDF\Facade\Pdf::class) && ! class_exists(PDF::class)) {
            return redirect()->route('mahasiswa.krs.index')->with('error', 'Dompdf package not installed. Run: composer require barryvdh/laravel-dompdf');
        }

        $filename = 'krs-' . Str::slug($user->name ?? 'student', '-') . '.pdf';
        $pdf = PDF::loadView('mahasiswa.krs.pdf', compact('user', 'krsList', 'semester', 'totalSKS'));

        return $pdf->stream($filename);
    }
}
