<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowRequest extends Model
{
    protected $fillable = [
        'requester_id', 'event_name', 'event_date', 'expected_return_date',
        'status', 'reviewed_by', 'review_notes', 'reviewed_at', 'email_sent_at',
    ];

    protected $casts = [
        'event_date'           => 'date',
        'expected_return_date' => 'date',
        'reviewed_at'          => 'datetime',
        'email_sent_at'        => 'datetime',
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function items()
    {
        return $this->hasMany(BorrowRequestItem::class);
    }

    public function custodyTransactions()
    {
        return $this->hasMany(CustodyTransaction::class);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending'   => 'badge-warning',
            'approved'  => 'badge-success',
            'declined'  => 'badge-danger',
            'returned'  => 'badge-info',
            'cancelled' => 'badge-secondary',
            default     => 'badge-light',
        };
    }
}
