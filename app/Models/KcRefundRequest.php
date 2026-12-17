<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KcRefundRequest extends Model
{
    protected $table = 'kc_refund_requests';

    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(KcOrder::class, 'order_id');
    }
}