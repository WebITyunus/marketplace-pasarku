<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class store_subscribe extends Model
{
    protected $table='store_subscriptions';
    protected $fillable = ['store_id','subscription_plan_id','starts_at','ends_at','trial_starts_at','trial_ends_at','status'];

    public function store(): BelongsTo{
        return $this->belongsTo(stores::class,'store_id');
    }
    public function subscribe_plan(): BelongsTo{
        return $this->belongsTo(subscribe_plans::class,'subscription_plan_id');
    }

}
