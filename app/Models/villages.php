<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Stores;

class villages extends Model
{
        protected $fillable = [
        'district_id',
        'name',
        'code',
    ];

    public function district()
    {
        return $this->belongsTo(districts::class);
    }
        public function stores(): HasMany{
        return $this->hasMany(Stores::class);
    }
}
