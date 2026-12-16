<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_code', 'name', 'category', 'description',
        'quantity_total', 'quantity_available', 'status',
        'recorded_location', 'custodian_id', 'registered_by',
    ];

    // Allowed categories
    const CATEGORIES = ['Equipment', 'Design Materials', 'Merchandise', 'Other'];

    // Category prefix map for asset codes
    const CATEGORY_PREFIXES = [
        'Equipment'        => 'EQP',
        'Design Materials' => 'DES',
        'Merchandise'      => 'MER',
        'Other'            => 'OTH',
    ];

    const STATUSES = ['available', 'borrowed', 'under_maintenance', 'unavailable', 'lost'];

    // ── Relationships ─────────────────────────────────────────
    public function custodian()
    {
        return $this->belongsTo(User::class, 'custodian_id');
    }

    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function qrCode()
    {
        return $this->hasOne(QrCode::class);
    }

    public function custodyTransactions()
    {
        return $this->hasMany(CustodyTransaction::class)->latest();
    }

    public function conditionInspections()
    {
        return $this->hasMany(ConditionInspection::class)->latest('inspection_date');
    }

    public function borrowRequestItems()
    {
        return $this->hasMany(BorrowRequestItem::class);
    }

    // ── Helpers ───────────────────────────────────────────────
    public function isAvailable(): bool
    {
        return $this->status === 'available' && $this->quantity_available > 0;
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'available'        => 'badge-success',
            'borrowed'         => 'badge-warning',
            'under_maintenance'=> 'badge-secondary',
            'unavailable'      => 'badge-danger',
            'lost'             => 'badge-dark',
            default            => 'badge-light',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'available'        => 'Available',
            'borrowed'         => 'Borrowed',
            'under_maintenance'=> 'Under Maintenance',
            'unavailable'      => 'Unavailable',
            'lost'             => 'Lost',
            default            => ucfirst($this->status),
        };
    }

    // Generate next asset code for a given category
    public static function generateAssetCode(string $category): string
    {
        $prefix = self::CATEGORY_PREFIXES[$category] ?? 'OTH';
        $last = self::where('asset_code', 'like', "SP-{$prefix}-%")
                    ->orderByDesc('id')->first();
        $nextNum = $last
            ? ((int) substr($last->asset_code, -4)) + 1
            : 1;
        return sprintf('SP-%s-%04d', $prefix, $nextNum);
    }
}
