<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MataKuliah extends Model
{
    protected $table = 'matakuliah';
    protected $primaryKey = 'kode_matakuliah';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['kode_matakuliah', 'nama_matakuliah', 'sks'];
    public $timestamps = true;

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'kode_matakuliah', 'kode_matakuliah');
    }

    public function krs(): HasMany
    {
        return $this->hasMany(Krs::class, 'kode_matakuliah', 'kode_matakuliah');
    }

    public function mahasiswa(): BelongsToMany
    {
        return $this->belongsToMany(
            Mahasiswa::class,
            'krs',
            'kode_matakuliah',
            'npm',
            'kode_matakuliah',
            'npm'
        )->withTimestamps();
    }
}
