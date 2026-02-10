<?php

namespace Modules\Roles\Infrastructure\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'order',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Relación: Un módulo tiene muchos permisos
     */
    public function permissions(): HasMany
    {
        return $this->hasMany(Permission::class);
    }

    /**
     * Obtener solo el permiso de tipo 'modulo' (raíz)
     */
    public function modulePermission(): HasMany
    {
        return $this->hasMany(Permission::class)
            ->where('type', 'modulo')
            ->whereNull('permission_id');
    }

    /**
     * Relación para obtener el permiso principal del módulo (hasOne)
     */
    public function module()
    {
        return $this->hasOne(Permission::class)
            ->where('type', 'modulo')
            ->whereNull('permission_id');
    }

    /**
     * Scope: Solo módulos activos
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope: Ordenados por el campo 'order'
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Verificar si el módulo está activo
     */
    public function isActive(): bool
    {
        return $this->status === true;
    }
}
