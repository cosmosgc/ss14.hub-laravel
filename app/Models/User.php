<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'created_time',
        'last_username_change',
        'admin_locked',
        'admin_notes',
        'patreon_id',
        'current_tier',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'created_time' => 'datetime',
            'last_username_change' => 'datetime',
            'admin_locked' => 'boolean',
        ];
    }

    public function pastAccountNames()
    {
        return $this->hasMany(PastAccountName::class);
    }

    public function accountLogs()
    {
        return $this->hasMany(AccountLog::class);
    }

    public function patron()
    {
        return $this->hasOne(Patron::class);
    }

    public function oauthClients()
    {
        return $this->hasMany(\Laravel\Passport\Client::class, 'user_id');
    }

    public function isSysAdmin()
    {
        return $this->role === 'SysAdmin';
    }

    public function isServerHubAdmin()
    {
        return in_array($this->role, ['SysAdmin', 'ServerHubAdmin']);
    }

    public function hwids()
    {
        return $this->belongsToMany(Hwid::class, 'hwid_users')
            ->withPivot(['first_used', 'last_used'])
            ->withTimestamps();
    }
}
