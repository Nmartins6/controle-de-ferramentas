<?php

namespace App\Models;

use Database\Factories\ToolDeliveryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ToolDelivery extends Model
{
    /** @use HasFactory<ToolDeliveryFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_profile_id',
        'tool_request_id',
        'delivered_by_user_id',
        'status',
        'delivered_at',
        'confirmed_by_user_id',
        'confirmed_at',
        'refused_by_user_id',
        'refused_at',
        'refusal_reason',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'delivered_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'refused_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<EmployeeProfile, ToolDelivery>
     */
    public function employeeProfile(): BelongsTo
    {
        return $this->belongsTo(EmployeeProfile::class);
    }

    /**
     * @return BelongsTo<ToolRequest, ToolDelivery>
     */
    public function toolRequest(): BelongsTo
    {
        return $this->belongsTo(ToolRequest::class);
    }

    /**
     * @return BelongsTo<User, ToolDelivery>
     */
    public function deliveredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'delivered_by_user_id');
    }

    /**
     * @return BelongsTo<User, ToolDelivery>
     */
    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by_user_id');
    }

    /**
     * @return BelongsTo<User, ToolDelivery>
     */
    public function refusedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'refused_by_user_id');
    }

    /**
     * @return HasMany<ToolDeliveryItem>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ToolDeliveryItem::class);
    }

    /**
     * @param  Builder<ToolDelivery>  $query
     * @return Builder<ToolDelivery>
     */
    public function scopePendingConfirmation(Builder $query): Builder
    {
        return $query->where('status', 'pending_confirmation');
    }
}
