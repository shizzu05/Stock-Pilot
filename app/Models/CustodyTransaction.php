<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustodyTransaction extends Model
{
    protected $fillable = [
        'item_id', 'transaction_type', 'quantity', 'from_user_id', 'to_user_id',
        'recorded_by', 'transaction_date', 'expected_return_date', 'actual_return_date',
        'condition_before', 'condition_after', 'notes', 'borrow_request_id',
    ];

    protected $casts = [
        'transaction_date'     => 'date',
        'expected_return_date' => 'date',
        'actual_return_date'   => 'date',
    ];

    public function item()       { return $this->belongsTo(Item::class); }
    public function fromUser()   { return $this->belongsTo(User::class, 'from_user_id'); }
    public function toUser()     { return $this->belongsTo(User::class, 'to_user_id'); }
    public function recorder()   { return $this->belongsTo(User::class, 'recorded_by'); }
    public function borrowRequest() { return $this->belongsTo(BorrowRequest::class); }

    public function isOverdue(): bool
    {
        return $this->transaction_type === 'borrowing'
            && is_null($this->actual_return_date)
            && $this->expected_return_date?->isPast();
    }
}
