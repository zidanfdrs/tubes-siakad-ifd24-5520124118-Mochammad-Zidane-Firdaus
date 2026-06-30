<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Jadwal;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswaData = Mahasiswa::where('npm', auth()->user()->npm ?? '')
            ->with(['krs.matakuliah', 'dosen'])
            ->first();

        $krsList = $mahasiswaData?->krs ?? collect();
        $krsCount = $krsList->count();
        $totalSKS = $krsList->sum(fn($k) => $k->matakuliah->sks ?? 0);
        $dosenWali = $mahasiswaData?->dosen;

        // Jadwal hari ini
        $today = Carbon::now()->format('l');
        $dayMap = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'];
        $todayIndo = $dayMap[$today] ?? $today;

        $enrolledKodes = $krsList->pluck('kode_matakuliah')->toArray();
        $todayJadwals = Jadwal::where('hari', $todayIndo)
            ->whereIn('kode_matakuliah', $enrolledKodes)
            ->with(['matakuliah', 'dosen'])
            ->orderBy('jam_mulai')
            ->get();

        return view('mahasiswa.dashboard', compact('krsList', 'krsCount', 'totalSKS', 'dosenWali', 'todayJadwals', 'todayIndo', 'mahasiswaData'));
    }
}
