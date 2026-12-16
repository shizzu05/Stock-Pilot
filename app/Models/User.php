<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // ── Role helpers ──────────────────────────────────────────
    public function isDirector(): bool  { return $this->role === 'director'; }
    public function isOfficer(): bool   { return $this->role === 'officer'; }
    public function isMember(): bool    { return $this->role === 'member'; }
    public function isAdviser(): bool   { return $this->role === 'adviser'; }

    public function canManageItems(): bool
    {
        return in_array($this->role, ['director', 'officer']);
    }

    // ── Relationships ─────────────────────────────────────────
    public function registeredItems()
    {
        return $this->hasMany(Item::class, 'registered_by');
    }

    public function custodiedItems()
    {
        return $this->hasMany(Item::class, 'custodian_id');
    }

    public function borrowRequests()
    {
        return $this->hasMany(BorrowRequest::class, 'requester_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
}
