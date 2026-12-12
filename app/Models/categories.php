<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class categories extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'parent_id',
        'store_id',
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Relasi ke kategori utama
    public function parent(): BelongsTo
    {
        return $this->belongsTo(
            categories::class,
            'parent_id'
        );
    }

    // Relasi ke subkategori
    public function children(): HasMany
    {
        return $this->hasMany(
            categories::class,
            'parent_id'
        );
    }

    // Relasi ke toko pemilik subkategori
    public function store(): BelongsTo
    {
        return $this->belongsTo(
            Stores::class,
            'store_id'
        );
    }

    // Relasi ke listing
    public function listings(): HasMany
    {
        return $this->hasMany(
            Listing::class,
            'category_id'
        );
    }
}
