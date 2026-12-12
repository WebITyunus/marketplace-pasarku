<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    protected $with = ['user','store','category','brand'];
    protected $fillable = [
        'user_id',
        'store_id',
        'category_id',
        'brand_id',
        'name',
        'slug',
        'description',
        'condition',
        'price',
        'stock',
        'is_negotiable',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_negotiable' => 'boolean',
        ];
    }

    public const CONDITIONS = [
    'new' => 'Baru',
    'used' => 'Bekas',
    'refurbished' => 'Refurbished',
];

public const STATUSES = [
    'active' => 'Aktif',
    'inactive' => 'Tidak Aktif',
];

public function category(): BelongsTo
{
    return $this->belongsTo(categories::class, 'category_id');
}

public function brand(): BelongsTo
{
    return $this->belongsTo(brands::class, 'brand_id');
}

public function store(): BelongsTo
{
    return $this->belongsTo(Stores::class, 'store_id');
}

public function user(): BelongsTo
{
    return $this->belongsTo(User::class, 'user_id');
}

public function images(): HasMany
{
    return $this->hasMany(ListingImage::class, 'listing_id')
        ->orderBy('sort_order');
}

public function primaryImage()
{
    return $this->hasOne(ListingImage::class, 'listing_id')
        ->where('is_primary', true);
}

}
