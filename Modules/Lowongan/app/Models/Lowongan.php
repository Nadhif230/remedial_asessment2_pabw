<?php

namespace Modules\Lowongan\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Lamaran\Models\Lamaran;

class Lowongan extends Model
{
    protected $fillable = [
        'posisi',
        'perusahaan',
        'lokasi_kerja',
        'deskripsi',
        'gaji',
    ];

    public function lamarans(): HasMany
    {
        return $this->hasMany(Lamaran::class);
    }
}
