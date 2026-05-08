<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdvertisedServer extends Model
{
    protected $fillable = [
        'address',
        'expires',
        'status_data',
        'info_data',
        'advertiser_address',
        'inferred_tags',
        'server_name',
        'server_player_list',
        'server_tags',
        'list_names_admin',
    ];

    protected $casts = [
        'expires' => 'datetime',
        'status_data' => 'array',
        'info_data' => 'array',
        'server_player_list' => 'array',
        'server_tags' => 'array',
    ];

    public function statusArchives()
    {
        return $this->hasMany(ServerStatusArchive::class, 'server_id');
    }
}
