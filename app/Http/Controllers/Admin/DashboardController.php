<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Krs;
use App\Models\Jadwal;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDosen = Dosen::count();
        $totalMahasiswa = Mahasiswa::count();
        $totalMatakuliah = MataKuliah::count();
        $totalKRS = Krs::count();

        $latestKRS = Krs::with('mahasiswa', 'matakuliah')->orderBy('created_at', 'desc')->limit(5)->get();

        // Get today's schedules
        $today = Carbon::now()->format('l'); // Get day name in English
        $dayMap = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'];
        $todayIndo = $dayMap[$today] ?? $today;

        $todayJadwals = Jadwal::where('hari', $todayIndo)->with('matakuliah', 'dosen')->get();
        $topCourses = MataKuliah::withCount('krs')->orderBy('krs_count', 'desc')->limit(5)->get();

        return view('admin.dashboard', compact('totalDosen', 'totalMahasiswa', 'totalMatakuliah', 'totalKRS', 'latestKRS', 'todayJadwals', 'topCourses'));
    }
}
