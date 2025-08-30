<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'kyc_detail_id',
        'invoice_number',
        'amount',
        'issue_date',
        'due_date',
        'status',
        'items',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'issue_date' => 'date',
        'due_date' => 'date',
        'items' => 'array',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function kycDetail()
    {
        return $this->belongsTo(KYCDetail::class);
    }
}