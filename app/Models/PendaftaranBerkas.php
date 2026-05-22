<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftaranBerkas extends Model
{
    protected $guarded = [];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function pendaftaranSidang(): BelongsTo
    {
        return $this->belongsTo(PendaftaranSidang::class);
    }
}
