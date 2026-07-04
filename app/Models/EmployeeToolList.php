<?php

namespace App\Models;

use Database\Factories\EmployeeToolListFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeToolList extends Model
{
    /** @use HasFactory<EmployeeToolListFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_profile_id',
        'status',
        'active',
        'last_reviewed_at',
        'review_due_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'last_reviewed_at' => 'datetime',
            'review_due_at' => 'date',
        ];
    }

    /**
     * @return BelongsTo<EmployeeProfile, EmployeeToolList>
     */
    public function employeeProfile(): BelongsTo
    {
        return $this->belongsTo(EmployeeProfile::class);
    }

    /**
     * @return HasMany<EmployeeToolListItem>
     */
    public function items(): HasMany
    {
        return $this->hasMany(EmployeeToolListItem::class);
    }

    /**
     * @param  Builder<EmployeeToolList>  $query
     * @return Builder<EmployeeToolList>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where($query->qualifyColumn('active'), true);
    }
}
