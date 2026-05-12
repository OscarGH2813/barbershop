<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoyaltyReward extends Model
{
    protected $fillable = [
        'client_id',
        'completed_count',
        'total_services_redeemed',
        'last_service_at',
    ];

    protected function casts(): array
    {
        return [
            'last_service_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function discountLogs(): HasMany
    {
        return $this->hasMany(LoyaltyDiscountLog::class, 'client_id', 'client_id');
    }

    // Si el contador de completados es múltiplo de 10 y > 0, aplica descuento
    public function hasDiscountAvailable(): bool
    {
        return $this->completed_count > 0 && $this->completed_count % 10 === 0;
    }
}
