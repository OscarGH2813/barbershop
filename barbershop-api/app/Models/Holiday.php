<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    protected $fillable = [
        'date',
        'name',
        'is_recurring_annually',
    ];

    protected function casts(): array
    {
        return [
            'date'                   => 'date',
            'is_recurring_annually'  => 'boolean',
        ];
    }
}
