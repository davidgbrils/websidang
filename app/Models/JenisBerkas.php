<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisBerkas extends Model
{
    protected $table = 'jenis_berkas';

    protected $guarded = [];

    protected $casts = [
        'wajib' => 'boolean',
    ];
}
