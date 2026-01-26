<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TableQrCode extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'bar_id',
        'label',
        'status',
        'qr_image_path',
        'qr_link',
        'scans_today',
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
}

