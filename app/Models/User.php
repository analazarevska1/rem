<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public const INVESTOR = 'investor';
    public const ADMIN = 'admin';

    // role, is_active and capital_cents are deliberately NOT fillable.
    protected $fillable = ['name', 'email', 'password', 'is_anonymous'];

    protected $hidden = ['password', 'remember_token', 'invitation_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_anonymous' => 'boolean',
            'capital_cents' => 'integer',
            'invited_at' => 'datetime',
            'joined_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ADMIN;
    }

    /** disabled | invited | active */
    public function state(): string
    {
        if (! $this->is_active) {
            return 'disabled';
        }

        return $this->joined_at ? 'active' : 'invited';
    }

    public function capitalGrants(): HasMany
    {
        return $this->hasMany(CapitalGrant::class)->latest('created_at')->latest('id');
    }

    public function investments(): HasMany
    {
        return $this->hasMany(Investment::class)->latest('submitted_at')->latest('id');
    }
}
