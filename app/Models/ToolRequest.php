<?php

namespace App\Models;

use Database\Factories\ToolRequestFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class ToolRequest extends Model
{
    /** @use HasFactory<ToolRequestFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_profile_id',
        'requested_by_user_id',
        'status',
        'reason',
        'notes',
        'reviewed_by_user_id',
        'reviewed_at',
        'review_notes',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<EmployeeProfile, ToolRequest>
     */
    public function employeeProfile(): BelongsTo
    {
        return $this->belongsTo(EmployeeProfile::class);
    }

    /**
     * @return BelongsTo<User, ToolRequest>
     */
    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_user_id');
    }

    /**
     * @return BelongsTo<User, ToolRequest>
     */
    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by_user_id');
    }

    /**
     * @return HasMany<ToolRequestItem>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ToolRequestItem::class);
    }

    /**
     * @return HasOne<ToolDelivery>
     */
    public function toolDelivery(): HasOne
    {
        return $this->hasOne(ToolDelivery::class);
    }

    /**
     * @param  Builder<ToolRequest>  $query
     * @return Builder<ToolRequest>
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }
}
