<?php

namespace App\Models;

use Database\Factories\MaintenanceTeamFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceTeam extends Model
{
    /** @use HasFactory<MaintenanceTeamFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'manager_user_id',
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
     * @return BelongsTo<User, MaintenanceTeam>
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_user_id');
    }

    /**
     * @return HasMany<EmployeeProfile>
     */
    public function employees(): HasMany
    {
        return $this->hasMany(EmployeeProfile::class);
    }

    /**
     * @param  Builder<MaintenanceTeam>  $query
     * @return Builder<MaintenanceTeam>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where($query->qualifyColumn('active'), true);
    }

    /**
     * @param  Builder<MaintenanceTeam>  $query
     * @return Builder<MaintenanceTeam>
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin() || $user->isPcm()) {
            return $query;
        }

        if ($user->isManager()) {
            return $query->where($query->qualifyColumn('manager_user_id'), $user->id);
        }

        return $query->whereRaw('1 = 0');
    }
}
