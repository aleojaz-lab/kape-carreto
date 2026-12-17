<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KcInventory extends Model
{
    protected $table = 'kc_inventories';
    protected $guarded = [];

    public function supplier()
    {
        return $this->belongsTo(KcSupplier::class, 'supplier_id');
    }
}