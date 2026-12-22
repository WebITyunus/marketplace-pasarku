<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stores extends Model
{
    protected $table = 'stores';

    protected $fillable = [
        'user_id',
        'regencies_id',
        'villages_id',
        'district_id',
        'province_id',
        'name',
        'slug',
        'description',
        'logo',
        'banner',
        'phone',
        'whatsapp',
        'address',
        'district',
        'city',
        'province',
        'verification_status',
        'status',
        'verified_at'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function district(): BelongsTo{
        return $this->belongsTo(districts::class);
    }
        public function regencies(): BelongsTo{
        return $this->belongsTo(regencies::class);
    }
        public function villages(): BelongsTo{
        return $this->belongsTo(villages::class);
    }
}
