<?php

namespace App\Models;

use Database\Factories\ToolTypeFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ToolType extends Model
{
    /** @use HasFactory<ToolTypeFactory> */
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'tool_category_id',
        'name',
        'description',
        'unit',
        'active',
        'purchase_url',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<ToolCategory, ToolType>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ToolCategory::class, 'tool_category_id');
    }

    /**
     * @param  Builder<ToolType>  $query
     * @return Builder<ToolType>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where($query->qualifyColumn('active'), true);
    }

    /**
     * @return HasMany<StandardToolKitItem>
     */
    public function standardToolKitItems(): HasMany
    {
        return $this->hasMany(StandardToolKitItem::class);
    }

    /**
     * @return HasMany<EmployeeToolListItem>
     */
    public function employeeToolListItems(): HasMany
    {
        return $this->hasMany(EmployeeToolListItem::class);
    }

    /**
     * @return HasMany<ToolRequestItem>
     */
    public function toolRequestItems(): HasMany
    {
        return $this->hasMany(ToolRequestItem::class);
    }

    /**
     * @return HasMany<ToolDeliveryItem>
     */
    public function toolDeliveryItems(): HasMany
    {
        return $this->hasMany(ToolDeliveryItem::class);
    }

    /**
     * @return HasMany<ToolIncident>
     */
    public function toolIncidents(): HasMany
    {
        return $this->hasMany(ToolIncident::class);
    }
}
