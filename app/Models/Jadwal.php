<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    protected $table = 'jadwal';
    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = ['kode_matakuliah', 'nidn', 'kelas', 'hari', 'jam_mulai'];
    public $timestamps = true;
    protected $casts = [
        'jam_mulai' => 'datetime:H:i',
    ];

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'nidn', 'nidn');
    }

    public function matakuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class, 'kode_matakuliah', 'kode_matakuliah');
    }
}
