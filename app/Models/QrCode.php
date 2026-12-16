<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'item_id', 'qr_data', 'qr_image_path', 'generated_at', 'generated_by',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function generatedBy()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
