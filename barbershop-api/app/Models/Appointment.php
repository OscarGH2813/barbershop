<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_id',
        'barber_id',
        'service_id',
        'starts_at',
        'ends_at',
        'status',
        'base_price',
        'dynamic_increment',
        'discount_amount',
        'final_price',
        'notes',
        'cancellation_reason',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at'         => 'datetime',
            'ends_at'           => 'datetime',
            'cancelled_at'      => 'datetime',
            'status'            => AppointmentStatus::class,
            'base_price'        => 'decimal:2',
            'dynamic_increment' => 'decimal:2',
            'discount_amount'   => 'decimal:2',
            'final_price'       => 'decimal:2',
        ];
    }

    // --- Relaciones ---

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    // --- Scopes ---

    public function scopeActive($query)
    {
        return $query->whereIn('status', [
            AppointmentStatus::Pending->value,
            AppointmentStatus::Confirmed->value,
        ]);
    }

    public function scopeUpcoming($query)
    {
        return $query->active()->where('starts_at', '>', now());
    }
}
