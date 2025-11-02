<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Staff extends Model
{
    use HasFactory;

    protected $table = 'staff';

    protected $fillable = [
        'bar_id',
        'name',
        'email',
        'phone_number',
        'role',
        'unique_code',
        'link',
        'qr_code',
        'assigned_table',
        'total_orders_handled',
        'total_sales',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    public function bar()
    {
        return $this->belongsTo(Bar::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'staff_id');
    }

    protected static function booted()
    {
        static::creating(function ($staff) {
            if (empty($staff->unique_code)) {
                $staff->unique_code = strtoupper(Str::random(8));
            }
        });
    }

    public function getStaffLinkAttribute()
    {
        $domain = str_replace(['http://', 'https://'], '', env('APP_DOMAIN'));
        return "http://{$this->bar->subdomain}/staff/{$this->unique_code}";
    }
}
