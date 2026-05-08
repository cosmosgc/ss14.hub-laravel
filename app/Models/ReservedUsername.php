<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservedUsername extends Model
{
    protected $fillable = ['username', 'reserved_by', 'reserved_at', 'reason'];

    protected $casts = [
        'reserved_at' => 'datetime',
    ];
}
