<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Investment extends Model
{
    public const PENDING = 'pending';
    public const APPROVED = 'approved';
    public const DECLINED = 'declined';
    public const CANCELLED = 'cancelled';

    public const STATUSES = [self::PENDING, self::APPROVED, self::DECLINED, self::CANCELLED];

    /** Statuses that hold money. */
    public const COMMITTED = [self::PENDING, self::APPROVED];

    protected $fillable = ['user_id', 'title', 'total_cents', 'status', 'submitted_at', 'reviewed_at', 'reviewed_by', 'admin_note'];

    protected function casts(): array
    {
        return ['total_cents' => 'integer', 'submitted_at' => 'datetime', 'reviewed_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvestmentItem::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::PENDING;
    }
}
