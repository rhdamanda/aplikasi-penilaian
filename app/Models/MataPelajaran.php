<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'kkm',
    ];

    protected $casts = [
        'kkm' => 'decimal:2',
    ];

    public function nilais(): HasMany
    {
        return $this->hasMany(Nilai::class);
    }
}