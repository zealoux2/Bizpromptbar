<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class TableQrCode extends Model
{
    use HasFactory;

    protected $table = 'table_qr_codes';

    protected $fillable = [
        'bar_id',
        'label',
        'status',
        'qr_image_path',
        'qr_link',
        'scans_today',
        'unique_code',
        'scans_total',
        'last_scanned_at',
    ];

    protected $casts = [
        'last_scanned_at' => 'datetime',
    ];

    public function bar()
    {
        return $this->belongsTo(Bar::class);
    }

    protected static function booted()
    {
        static::creating(function ($qr) {
            if (empty($qr->unique_code)) {
                $qr->unique_code = strtoupper(Str::random(8));
            }
        });
    }

    public function generateQrLink()
    {
        $domain = str_replace(['http://', 'https://'], '', env('APP_DOMAIN'));
        return "http://{$this->bar->subdomain}/table/{$this->unique_code}";
    }
}

