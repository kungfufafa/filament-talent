<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SatelliteWebhook extends Model
{
    protected $fillable = [
        'name',
        'url',
        'secret_token',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
