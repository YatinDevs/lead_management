<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KYCDetail extends Model
{
    use HasFactory;

    // Specify the correct table name
    protected $table = 'kyc_details';

    protected $fillable = [
        'client_id',
        'gst_number',
        'company_name',
        'company_address',
        'authorized_person_name',
        'authorized_person_phone',
        'authorized_person_email',
        'coordinator_name',
        'coordinator_phone',
        'coordinator_email',
        'service_details',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}