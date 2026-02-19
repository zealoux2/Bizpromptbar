<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'bar_id',
        'phone',
        'name',
        'customer_token',
        'loyalty_points',
        'sms_opt_in',
        'total_spent',
        'bonus_balance',
        'total_bonus_awarded',
    ];

    public function bar()
    {
        return $this->belongsTo(Bar::class);
    }

    public function visits()
    {
        return $this->hasMany(StoreVisit::class);
    }
}
