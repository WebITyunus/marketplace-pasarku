<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Stores;
use Illuminate\Database\Eloquent\Relations\HasMany;

class regencies extends Model
{
        protected $fillable = [
        'province_id',
        'name',
        'code',
    ];

    public function province()
    {
        return $this->belongsTo(provinces::class);
    }

        public function stores(): HasMany{
        return $this->hasMany(Stores::class);
    }
}
