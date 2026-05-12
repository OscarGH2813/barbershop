<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DynamicPriceRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'increment',
        'conditions',
        'is_active',
        'priority',
    ];

    protected function casts(): array
    {
        return [
            'conditions' => 'array',
            'increment'  => 'decimal:2',
            'is_active'  => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('priority');
    }
}
