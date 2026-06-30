<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'npm';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['npm', 'nidn', 'nama'];
    public $timestamps = true;

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'nidn', 'nidn');
    }

    public function krs(): HasMany
    {
        return $this->hasMany(Krs::class, 'npm', 'npm');
    }

    public function matakuliah(): BelongsToMany
    {
        return $this->belongsToMany(
            MataKuliah::class,
            'krs',
            'npm',
            'kode_matakuliah',
            'npm',
            'kode_matakuliah'
        )->withTimestamps();
    }
}
