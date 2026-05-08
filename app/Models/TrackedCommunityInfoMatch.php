<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackedCommunityInfoMatch extends Model
{
    protected $fillable = ['community_id', 'path', 'field'];

    public function community()
    {
        return $this->belongsTo(TrackedCommunity::class, 'community_id');
    }
}
