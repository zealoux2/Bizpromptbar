<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bar extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'name',
        'subdomain',
        'slug',
        'address',
        'phone_number',
        'logo',
        'description',
        'total_sales',
        'total_profit',
        'total_loss',
        'tax_fee',
        'service_fee',
        'bar_status',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function staff()
    {
        return $this->hasMany(Staff::class);
    }

    public function tables()
    {
        return $this->hasMany(TableQrCode::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function categories()
    {
        return $this->hasMany(\App\Models\ProductCategory::class);
    }

    public function staffcategories()
    {
        return $this->hasMany(\App\Models\StaffCategory::class);
    }

    /**
     * Return the full domain for this bar using APP_DOMAIN.
     */
    public function fullDomain(): string
    {
        $base = config('app.domain', env('APP_DOMAIN', '127.0.0.1.localtest.me'));
        return "{$this->subdomain}.{$base}";
    }
}
