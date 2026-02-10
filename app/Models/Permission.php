<?php

namespace App\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Permission extends SpatiePermission
{
    use LogsActivity;

    protected $fillable = [
        'name',
        'guard_name',
        'description',
        'module_id',
    ];

    protected $casts = [
        'module_id' => 'integer',
    ];

    /**
     * Activity log configuration
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'description', 'module_id'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Permission {$eventName}");
    }

    /**
     * Scope: Permissions of a specific module
     */
    public function scopeOfModule(Builder $query, int $moduleId): Builder
    {
        return $query->where('module_id', $moduleId);
    }

    /**
     * Scope: Permissions by action type
     */
    public function scopeByAction(Builder $query, string $action): Builder
    {
        return $query->where('name', 'like', "%.{$action}");
    }

    /**
     * Scope: Read-only permissions
     */
    public function scopeReadOnly(Builder $query): Builder
    {
        return $query->where('name', 'like', '%.view');
    }

    /**
     * Scope: Writable permissions
     */
    public function scopeWritable(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->where('name', 'like', '%.create')
              ->orWhere('name', 'like', '%.edit')
              ->orWhere('name', 'like', '%.delete');
        });
    }

    /**
     * Check if it's a root module permission
     */
    public function isModulePermission(): bool
    {
        return !str_contains($this->name, '.');
    }

    /**
     * Get module name from permission
     */
    public function getModuleName(): string
    {
        return explode('.', $this->name)[0] ?? $this->name;
    }

    /**
     * Get action from permission
     */
    public function getAction(): ?string
    {
        $parts = explode('.', $this->name);
        return $parts[1] ?? null;
    }
}
