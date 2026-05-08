<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackedCommunityDomain extends Model
{
    protected $fillable = ['community_id', 'domain_name'];

    public function community()
    {
        return $this->belongsTo(TrackedCommunity::class, 'community_id');
    }
}
