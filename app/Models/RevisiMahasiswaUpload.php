<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RevisiMahasiswaUpload extends Model
{
    protected $guarded = [];

    protected $casts = [
        'due_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public function sidang(): BelongsTo
    {
        return $this->belongsTo(Sidang::class);
    }
}
