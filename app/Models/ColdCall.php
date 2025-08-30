<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ColdCall extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'status',
        'notes',
        'call_back_time',
        'user_id',
    ];

    protected $casts = [
        'call_back_time' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}