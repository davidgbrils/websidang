<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiPublish extends Model
{
    protected $guarded = [];

    protected $casts = [
        'publish_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    public function sidang(): BelongsTo
    {
        return $this->belongsTo(Sidang::class);
    }
}
