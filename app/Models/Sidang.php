<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sidang extends Model
{
    protected $guarded = [];

    protected $casts = [
        'finalized_at' => 'datetime',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function pendaftaranSidang(): BelongsTo
    {
        return $this->belongsTo(PendaftaranSidang::class);
    }

    public function jadwal(): HasOne
    {
        return $this->hasOne(JadwalSidang::class);
    }

    public function penilai(): BelongsToMany
    {
        return $this->belongsToMany(Dosen::class, 'sidang_penguji')
            ->withPivot(['role', 'honor_rate', 'is_active'])
            ->withTimestamps();
    }

    public function nilai(): HasMany
    {
        return $this->hasMany(NilaiSidang::class);
    }

    public function nilaiPublish(): HasOne
    {
        return $this->hasOne(NilaiPublish::class);
    }

    public function revisi(): HasMany
    {
        return $this->hasMany(RevisiSidang::class);
    }

    public function revisiMahasiswaUpload(): HasOne
    {
        return $this->hasOne(RevisiMahasiswaUpload::class);
    }
}
