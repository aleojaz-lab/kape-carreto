<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KcShift extends Model
{
    protected $table = 'kc_shifts';
    protected $guarded = [];

    public function cashier()
    {
        return $this->belongsTo(KcUser::class, 'cashier_id');
    }
}