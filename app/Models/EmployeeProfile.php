<?php

namespace App\Models;

use Database\Factories\EmployeeProfileFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeProfile extends Model
{
    /** @use HasFactory<EmployeeProfileFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'position_id',
        'tool_code',
        'active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, EmployeeProfile>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Position, EmployeeProfile>
     */
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * @return HasMany<EmployeeToolList>
     */
    public function toolLists(): HasMany
    {
        return $this->hasMany(EmployeeToolList::class);
    }

    /**
     * @return HasMany<ToolRequest>
     */
    public function toolRequests(): HasMany
    {
        return $this->hasMany(ToolRequest::class);
    }

    /**
     * @return HasMany<ToolDelivery>
     */
    public function toolDeliveries(): HasMany
    {
        return $this->hasMany(ToolDelivery::class);
    }

    /**
     * @return HasMany<ToolIncident>
     */
    public function toolIncidents(): HasMany
    {
        return $this->hasMany(ToolIncident::class);
    }

    /**
     * @return HasOne<EmployeeToolList>
     */
    public function activeToolList(): HasOne
    {
        return $this->hasOne(EmployeeToolList::class)->where('active', true);
    }

    /**
     * @param  Builder<EmployeeProfile>  $query
     * @return Builder<EmployeeProfile>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    /**
     * @return Attribute<string, string>
     */
    protected function toolCode(): Attribute
    {
        return Attribute::make(
            set: fn (string $value): string => mb_strtoupper(trim($value)),
        );
    }
}
