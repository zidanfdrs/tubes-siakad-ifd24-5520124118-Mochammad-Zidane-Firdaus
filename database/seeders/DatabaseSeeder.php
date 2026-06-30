<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Jadwal;
use App\Models\Krs;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin SIAKAD',
            'email' => 'admin@siakad.ac.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create Dosen
        $dosens = [
            ['nidn' => '0001234567', 'nama' => 'Dr. Budi Santoso'],
            ['nidn' => '0002345678', 'nama' => 'Prof. Siti Nurhaliza'],
            ['nidn' => '0003456789', 'nama' => 'Dr. Ahmad Wijaya'],
        ];

        foreach ($dosens as $dosen) {
            Dosen::create($dosen);
        }

        // Create Mahasiswa
        $mahasiswas = [
            ['npm' => '5520124110', 'nidn' => '0001234567', 'nama' => 'Joni'],
            ['npm' => '5520124111', 'nidn' => '0002345678', 'nama' => 'Siti Rahmawati'],
            ['npm' => '5520124112', 'nidn' => '0003456789', 'nama' => 'Ravi Pratama'],
            ['npm' => '5520124113', 'nidn' => '0001234567', 'nama' => 'Dwi Putri Lestari'],
            ['npm' => '5520124114', 'nidn' => '0002345678', 'nama' => 'Eko Suryanto'],
            ['npm' => '5520124118', 'nidn' => '0002345678', 'nama' => 'Mochammad Zidane Firdaus'],
          
            ];

        foreach ($mahasiswas as $mhs) {
            Mahasiswa::create($mhs);

            // Create user for each mahasiswa
            User::create([
                'name' => $mhs['nama'],
                'email' => $mhs['npm'] . '@student.ac.id',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'npm' => $mhs['npm'],
            ]);
        }

        // Create Mata Kuliah
        $matakuliah = [
            ['kode_matakuliah' => 'CS001001', 'nama_matakuliah' => 'Pemrograman Dasar', 'sks' => 3],
            ['kode_matakuliah' => 'CS001002', 'nama_matakuliah' => 'Basis Data', 'sks' => 3],
            ['kode_matakuliah' => 'CS001003', 'nama_matakuliah' => 'Sistem Operasi', 'sks' => 3],
            ['kode_matakuliah' => 'CS001004', 'nama_matakuliah' => 'Jaringan Komputer', 'sks' => 4],
            ['kode_matakuliah' => 'CS001005', 'nama_matakuliah' => 'Struktur Data', 'sks' => 3],
        ];

        foreach ($matakuliah as $mk) {
            MataKuliah::create($mk);
        }

        // Create Jadwal
        $jadwals = [
            ['kode_matakuliah' => 'CS001001', 'nidn' => '0001234567', 'kelas' => 'A', 'hari' => 'Senin', 'jam_mulai' => '08:00:00'],
            ['kode_matakuliah' => 'CS001001', 'nidn' => '0001234567', 'kelas' => 'B', 'hari' => 'Selasa', 'jam_mulai' => '08:00:00'],
            ['kode_matakuliah' => 'CS001002', 'nidn' => '0002345678', 'kelas' => 'A', 'hari' => 'Rabu', 'jam_mulai' => '10:00:00'],
            ['kode_matakuliah' => 'CS001002', 'nidn' => '0002345678', 'kelas' => 'B', 'hari' => 'Kamis', 'jam_mulai' => '10:00:00'],
            ['kode_matakuliah' => 'CS001003', 'nidn' => '0003456789', 'kelas' => 'A', 'hari' => 'Jumat', 'jam_mulai' => '13:00:00'],
            ['kode_matakuliah' => 'CS001004', 'nidn' => '0001234567', 'kelas' => 'A', 'hari' => 'Senin', 'jam_mulai' => '10:00:00'],
            ['kode_matakuliah' => 'CS001005', 'nidn' => '0002345678', 'kelas' => 'A', 'hari' => 'Selasa', 'jam_mulai' => '13:00:00'],
            ['kode_matakuliah' => 'CS001005', 'nidn' => '0003456789', 'kelas' => 'B', 'hari' => 'Rabu', 'jam_mulai' => '13:00:00'],
        ];

        foreach ($jadwals as $jadwal) {
            Jadwal::create($jadwal);
        }

        // Create sample KRS
        $krs = [
            ['npm' => '5520124110', 'kode_matakuliah' => 'CS001001'],
            ['npm' => '5520124110', 'kode_matakuliah' => 'CS001002'],
            ['npm' => '5520124111', 'kode_matakuliah' => 'CS001001'],
            ['npm' => '5520124111', 'kode_matakuliah' => 'CS001003'],
            ['npm' => '5520124112', 'kode_matakuliah' => 'CS001002'],
            ['npm' => '5520124112', 'kode_matakuliah' => 'CS001004'],
            ['npm' => '5520124113', 'kode_matakuliah' => 'CS001005'],
            ['npm' => '5520124114', 'kode_matakuliah' => 'CS001001'],
        ];

        foreach ($krs as $k) {
            Krs::create($k);
        }
    }
}

