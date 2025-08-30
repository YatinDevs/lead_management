<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function coldCalls()
    {
        return $this->hasMany(ColdCall::class);
    }

    public function followUps()
    {
        return $this->hasMany(FollowUp::class);
    }

    public function hasPermission($permission)
    {
        if (!$this->role) {
            return false;
        }
        
        $permissions = json_decode($this->role->permissions, true) ?? [];
        return in_array($permission, $permissions);
    }
}