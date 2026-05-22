<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalSidang extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
        'published_at' => 'datetime',
    ];

    public function sidang(): BelongsTo
    {
        return $this->belongsTo(Sidang::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(JadwalSidangHistory::class);
    }
}
