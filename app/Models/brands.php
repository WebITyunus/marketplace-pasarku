<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class brands extends Model
{
    protected $table='brands';
    protected $fillable = ['name','store_id','slug','is_active'];

    public function listings() : HasMany{
        return $this->hasMany(Listing::class,'brand_id');
    }
}
