<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackedCommunity extends Model
{
    protected $fillable = [
        'name',
        'notes',
        'created',
        'last_updated',
        'is_banned',
    ];

    protected $casts = [
        'created' => 'datetime',
        'last_updated' => 'datetime',
        'is_banned' => 'boolean',
    ];

    public function addresses()
    {
        return $this->hasMany(TrackedCommunityAddress::class, 'community_id');
    }

    public function domains()
    {
        return $this->hasMany(TrackedCommunityDomain::class, 'community_id');
    }

    public function infoMatches()
    {
        return $this->hasMany(TrackedCommunityInfoMatch::class, 'community_id');
    }
}
