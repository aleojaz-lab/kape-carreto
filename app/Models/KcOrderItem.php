<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KcOrderItem extends Model
{
    protected $table = 'kc_order_items';

    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(KcOrder::class, 'order_id');
    }

    public function product()
    {
        return $this->belongsTo(KcProduct::class, 'product_id');
    }
}