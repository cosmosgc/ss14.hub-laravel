<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hwid extends Model
{
    protected $fillable = ['value', 'first_seen', 'last_seen', 'ban_count'];

    protected $casts = [
        'first_seen' => 'datetime',
        'last_seen' => 'datetime',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'hwid_users')
            ->withPivot(['first_used', 'last_used'])
            ->withTimestamps();
    }
}
