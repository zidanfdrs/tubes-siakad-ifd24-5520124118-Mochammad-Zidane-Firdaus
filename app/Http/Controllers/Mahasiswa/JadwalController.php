<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::with('matakuliah', 'dosen')->orderBy('hari')->orderBy('jam_mulai')->get();
        return view('mahasiswa.jadwal.index', compact('jadwals'));
    }
}
