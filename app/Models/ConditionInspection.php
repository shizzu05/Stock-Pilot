<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConditionInspection extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'item_id', 'inspected_by', 'inspection_date',
        'condition_result', 'notes', 'triggers_status_change',
    ];

    protected $casts = [
        'inspection_date'       => 'date',
        'triggers_status_change'=> 'boolean',
        'created_at'            => 'datetime',
    ];

    public function item()      { return $this->belongsTo(Item::class); }
    public function inspector() { return $this->belongsTo(User::class, 'inspected_by'); }
}
