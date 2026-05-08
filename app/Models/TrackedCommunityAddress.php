<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackedCommunityAddress extends Model
{
    protected $fillable = ['community_id', 'address'];

    public function community()
    {
        return $this->belongsTo(TrackedCommunity::class, 'community_id');
    }
}
