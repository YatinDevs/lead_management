<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'address',
        'notes',
        'priority',
        'source',
        'last_follow_up',
        'next_follow_up',
        'status',
    ];

    protected $casts = [
        'last_follow_up' => 'datetime',
        'next_follow_up' => 'datetime',
    ];

    public function services()
{
    return $this->belongsToMany(Service::class)->withPivot('notes', 'status');
}

    public function coldCalls()
    {
        return $this->hasMany(ColdCall::class);
    }

    public function followUps()
    {
        return $this->hasMany(FollowUp::class);
    }

    public function kycDetails()
    {
        return $this->hasOne(KYCDetail::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}