<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis',
        'nama_siswa',
        'kelas',
    ];

    public function nilais(): HasMany
    {
        return $this->hasMany(Nilai::class);
    }

    protected static function booted(): void
    {
        static::deleting(function (Siswa $siswa) {
            $siswa->nilais()->delete();
        });
    }
}