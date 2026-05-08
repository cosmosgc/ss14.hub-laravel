<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PastAccountName extends Model
{
    protected $fillable = [
        'user_id',
        'username',
        'changed_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
