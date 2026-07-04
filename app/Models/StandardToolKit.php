<?php

namespace App\Models;

use Database\Factories\StandardToolKitFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StandardToolKit extends Model
{
    /** @use HasFactory<StandardToolKitFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'position_id',
        'name',
        'description',
        'active',
        'is_primary',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'is_primary' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Position, StandardToolKit>
     */
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * @return HasMany<StandardToolKitItem>
     */
    public function items(): HasMany
    {
        return $this->hasMany(StandardToolKitItem::class);
    }

    /**
     * @param  Builder<StandardToolKit>  $query
     * @return Builder<StandardToolKit>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    /**
     * @param  Builder<StandardToolKit>  $query
     * @return Builder<StandardToolKit>
     */
    public function scopePrimary(Builder $query): Builder
    {
        return $query->where('is_primary', true);
    }
}
