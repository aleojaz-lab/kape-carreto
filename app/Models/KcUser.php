<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class KcUser extends Authenticatable
{
    use Notifiable;

    protected $table = 'kc_users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'refund_pin_hash',
        'role',
        'shift_schedule',
        'manager_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'refund_pin_hash',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getRememberTokenName(): string
    {
        return '';
    }
}