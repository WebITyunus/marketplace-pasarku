<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class districts extends Model
{
     protected $fillable = [
        'regency_id',
        'name',
        'code',
    ];

    public function regency()
    {
        return $this->belongsTo(regencies::class);
    }

    public function stores(): HasMany{
        return $this->hasMany(Stores::class);
    }
}
