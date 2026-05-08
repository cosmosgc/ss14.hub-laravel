<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HwidUser extends Model
{
    protected $fillable = ['hwid_id', 'user_id', 'first_used', 'last_used'];

    protected $casts = [
        'first_used' => 'datetime',
        'last_used' => 'datetime',
    ];

    public function hwid()
    {
        return $this->belongsTo(Hwid::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
