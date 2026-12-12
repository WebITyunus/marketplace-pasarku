<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class subscribe_plans extends Model
{
    protected $table = 'subscription_plans';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'duration_days',
        'trial_days',
        'product_limit',
        'features',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];
}
