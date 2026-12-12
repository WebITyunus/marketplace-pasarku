<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class subscription_payments extends Model
{
    protected $table='subscription_payments';
    protected $fillable = ['store_subscription_id','invoice_number','amount',
                           'payment_method','proof_path','status','paid_at',
                           'verified_by','verified_at','notes'
                           ];

    public function store_subscribe(): BelongsTo{
    return $this->belongsTo(store_subscribe::class,'store_subscription_id');
    }
    public function verified(): BelongsTo{
        return $this->belongsTo(User::class,'verified_by');
    }
}
