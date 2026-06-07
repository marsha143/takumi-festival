<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'registration_id',
        'sender_name',
        'bank_name',
        'account_no',
        'amount',
        'transfer_date',
        'transfer_time',
        'payment_proof',
        'submitted_at',
        'confirmed_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'submitted_at'  => 'datetime',
        'confirmed_at'  => 'datetime',
        'transfer_date' => 'date',
        'amount'        => 'decimal:2',
    ];

    // Relasi ke Registration
    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }
}