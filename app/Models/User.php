<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\Permission;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'email_verified_at',
        'password',
        'role',
        'active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'active' => 'boolean',
        ];
    }

    public function hasRole(UserRole $role): bool
    {
        return $this->role === $role;
    }

    public function hasPermission(Permission $permission): bool
    {
        return $this->role?->allows($permission) ?? false;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(UserRole::Admin);
    }

    public function isManager(): bool
    {
        return $this->hasRole(UserRole::Manager);
    }

    public function isPcm(): bool
    {
        return $this->hasRole(UserRole::Pcm);
    }

    public function isMaintainer(): bool
    {
        return $this->hasRole(UserRole::Maintainer);
    }

    /**
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where($query->qualifyColumn('active'), true);
    }

    /**
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeAdministrative(Builder $query): Builder
    {
        return $query->whereIn($query->qualifyColumn('role'), [
            UserRole::Admin->value,
            UserRole::Manager->value,
            UserRole::Pcm->value,
        ]);
    }

    /**
     * @return HasOne<EmployeeProfile>
     */
    public function employeeProfile(): HasOne
    {
        return $this->hasOne(EmployeeProfile::class);
    }

    /**
     * @return HasMany<MaintenanceTeam>
     */
    public function managedMaintenanceTeams(): HasMany
    {
        return $this->hasMany(MaintenanceTeam::class, 'manager_user_id');
    }

    /**
     * @return HasMany<ToolRequest>
     */
    public function requestedToolRequests(): HasMany
    {
        return $this->hasMany(ToolRequest::class, 'requested_by_user_id');
    }

    /**
     * @return HasMany<ToolRequest>
     */
    public function reviewedToolRequests(): HasMany
    {
        return $this->hasMany(ToolRequest::class, 'reviewed_by_user_id');
    }

    /**
     * @return HasMany<ToolDelivery>
     */
    public function deliveredToolDeliveries(): HasMany
    {
        return $this->hasMany(ToolDelivery::class, 'delivered_by_user_id');
    }

    /**
     * @return HasMany<ToolIncident>
     */
    public function reportedToolIncidents(): HasMany
    {
        return $this->hasMany(ToolIncident::class, 'reported_by_user_id');
    }

    /**
     * @return HasMany<ToolIncident>
     */
    public function resolvedToolIncidents(): HasMany
    {
        return $this->hasMany(ToolIncident::class, 'resolved_by_user_id');
    }
}
