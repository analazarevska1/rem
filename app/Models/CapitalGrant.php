<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CapitalGrant extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'amount_cents', 'note', 'created_by'];

    protected function casts(): array
    {
        return ['amount_cents' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
