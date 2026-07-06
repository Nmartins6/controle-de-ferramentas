<?php

namespace App\Models;

use Database\Factories\ToolIncidentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ToolIncident extends Model
{
    /** @use HasFactory<ToolIncidentFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_profile_id',
        'reported_by_user_id',
        'tool_type_id',
        'employee_tool_list_item_id',
        'type',
        'status',
        'description',
        'resolution_notes',
        'resolved_by_user_id',
        'resolved_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<EmployeeProfile, ToolIncident>
     */
    public function employeeProfile(): BelongsTo
    {
        return $this->belongsTo(EmployeeProfile::class);
    }

    /**
     * @return BelongsTo<User, ToolIncident>
     */
    public function reportedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by_user_id');
    }

    /**
     * @return BelongsTo<User, ToolIncident>
     */
    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by_user_id');
    }

    /**
     * @return BelongsTo<ToolType, ToolIncident>
     */
    public function toolType(): BelongsTo
    {
        return $this->belongsTo(ToolType::class);
    }

    /**
     * @return BelongsTo<EmployeeToolListItem, ToolIncident>
     */
    public function employeeToolListItem(): BelongsTo
    {
        return $this->belongsTo(EmployeeToolListItem::class);
    }

    /**
     * @param  Builder<ToolIncident>  $query
     * @return Builder<ToolIncident>
     */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'open');
    }
}
