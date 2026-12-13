<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    public const ACTIVE = 'active';
    public const COMPLETED = 'completed';

    protected $guarded = [];

    protected $with = ['category'];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'invested' => 'integer',
            'target_value' => 'integer',
            'target_return' => 'float',
            'progress' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::ACTIVE);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getLocationAttribute(): string
    {
        return $this->{'location_'.app()->getLocale()} ?? $this->location_en;
    }

    public function getDescriptionAttribute(): string
    {
        return $this->{'description_'.app()->getLocale()} ?? $this->description_en;
    }

    public function isActive(): bool
    {
        return $this->status === self::ACTIVE;
    }

    /** $variant: '' (16:9), 'card' or 'thumb' (3:2) */
    public function imageUrl(string $variant = ''): string
    {
        $file = $variant === '' ? $this->image : str_replace('.jpg', "-{$variant}.jpg", $this->image);

        return asset('images/projects/'.$file);
    }
}
