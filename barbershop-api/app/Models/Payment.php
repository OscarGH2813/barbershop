<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'appointment_id',
        'client_id',
        'amount',
        'method',
        'status',
        'gateway_transaction_id',
        'gateway_response',
        'paid_at',
    ];

    protected $hidden = [
        'gateway_response', // datos sensibles del gateway
    ];

    protected function casts(): array
    {
        return [
            'amount'            => 'decimal:2',
            'gateway_response'  => 'array',
            'paid_at'           => 'datetime',
        ];
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}
