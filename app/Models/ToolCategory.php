<?php

namespace App\Models;

use Database\Factories\ToolCategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ToolCategory extends Model
{
    /** @use HasFactory<ToolCategoryFactory> */
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<ToolType>
     */
    public function toolTypes(): HasMany
    {
        return $this->hasMany(ToolType::class);
    }

    /**
     * @param  Builder<ToolCategory>  $query
     * @return Builder<ToolCategory>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }
}
