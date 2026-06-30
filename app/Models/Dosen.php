<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosen extends Model
{
    protected $table = 'dosen';
    protected $primaryKey = 'nidn';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['nidn', 'nama'];
    public $timestamps = true;

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'nidn', 'nidn');
    }

    public function mahasiswa(): HasMany
    {
        return $this->hasMany(Mahasiswa::class, 'nidn', 'nidn');
    }
}
