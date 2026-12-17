<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KcPurchaseOrder extends Model
{
    protected $table = 'kc_purchase_orders';
    protected $guarded = [];

    public function supplier()
    {
        return $this->belongsTo(KcSupplier::class, 'supplier_id');
    }

    public function requester()
    {
        return $this->belongsTo(KcUser::class, 'requested_by');
    }
}