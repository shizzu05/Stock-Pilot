<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowRequestItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'borrow_request_id', 'item_id', 'quantity_requested', 'quantity_approved',
    ];

    public function borrowRequest()
    {
        return $this->belongsTo(BorrowRequest::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
