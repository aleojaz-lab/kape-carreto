<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KcOrder extends Model
{
    protected $table = 'kc_orders';

    protected $guarded = [];

    public function cashier()
    {
        return $this->belongsTo(KcUser::class, 'cashier_id');
    }

    public function items()
    {
        return $this->hasMany(KcOrderItem::class, 'order_id');
    }
}