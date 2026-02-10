<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use App\Enums\RoleType;

class Role extends SpatieRole
{
    use SoftDeletes, LogsActivity;

    protected $fillable = [
        'name',
        'guard_name',
        'description',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Activity log configuration
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'description'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Role {$eventName}")
            ->useLogName('roles');
    }

    /**
     * Scope: Active roles (not deleted)
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('deleted_at');
    }

    /**
     * Scope: Exclude protected system roles
     */
    public function scopeNotProtected(Builder $query): Builder
    {
        return $query->whereNotIn('name', [
            RoleType::SUPER_ADMIN->value,
        ]);
    }

    /**
     * Scope: With users count
     */
    public function scopeWithUsersCount(Builder $query): Builder
    {
        return $query->withCount('users');
    }

    /**
     * Check if role is protected
     */
    public function isProtected(): bool
    {
        try {
            $roleType = RoleType::from($this->name);
            return $roleType->isProtected();
        } catch (\ValueError $e) {
            return false;
        }
    }

    /**
     * Check if role can be deleted
     */
    public function canBeDeleted(): bool
    {
        // Cannot delete if protected
        if ($this->isProtected()) {
            return false;
        }

        // Cannot delete if has assigned users
        if ($this->users()->count() > 0) {
            return false;
        }

        return true;
    }

    /**
     * Get role type as enum
     */
    public function getRoleType(): ?RoleType
    {
        try {
            return RoleType::from($this->name);
        } catch (\ValueError $e) {
            return null;
        }
    }
}
