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
        'maintenance_team_id',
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
     * @return BelongsTo<MaintenanceTeam, EmployeeProfile>
     */
    public function maintenanceTeam(): BelongsTo
    {
        return $this->belongsTo(MaintenanceTeam::class);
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
        return $query->where($query->qualifyColumn('active'), true);
    }

    /**
     * @param  Builder<EmployeeProfile>  $query
     * @return Builder<EmployeeProfile>
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin() || $user->isPcm()) {
            return $query;
        }

        if ($user->isManager()) {
            return $query->whereHas(
                'maintenanceTeam',
                fn (Builder $teamQuery): Builder => $teamQuery->where('manager_user_id', $user->id),
            );
        }

        if ($user->isMaintainer()) {
            return $query->where($query->qualifyColumn('user_id'), $user->id);
        }

        return $query->whereRaw('1 = 0');
    }

    public function isVisibleTo(User $user): bool
    {
        if ($user->isAdmin() || $user->isPcm()) {
            return true;
        }

        if ($user->isManager()) {
            return $this->belongsToManager($user);
        }

        return $user->isMaintainer() && $this->user_id === $user->id;
    }

    public function belongsToManager(User $user): bool
    {
        if (! $user->isManager()) {
            return false;
        }

        $team = $this->relationLoaded('maintenanceTeam')
            ? $this->maintenanceTeam
            : $this->maintenanceTeam()->first();

        return $team?->manager_user_id === $user->id;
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
