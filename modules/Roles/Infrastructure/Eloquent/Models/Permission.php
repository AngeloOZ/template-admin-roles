<?php

namespace Modules\Roles\Infrastructure\Eloquent\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'guard_name',
        'type',
        'description',
        'module_id',
        'permission_id',
        'attributes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'attributes' => 'array', // JSON → Array automáticamente
    ];

    /**
     * Relación: Un permiso pertenece a un módulo
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    /**
     * Relación: Un permiso puede tener un padre (auto-referencia)
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Permission::class, 'permission_id');
    }

    /**
     * Relación: Un permiso puede tener muchos hijos
     */
    public function children(): HasMany
    {
        return $this->hasMany(Permission::class, 'permission_id');
    }

    /**
     * Alias para navegación (igual que children)
     */
    public function childrens(): HasMany
    {
        return $this->children();
    }

    /**
     * Scope: Solo permisos de tipo 'modulo'
     */
    public function scopeModulo($query)
    {
        return $query->where('type', 'modulo');
    }

    /**
     * Scope: Solo permisos de tipo 'submodulo'
     */
    public function scopeSubmodulo($query)
    {
        return $query->where('type', 'submodulo');
    }

    /**
     * Scope: Solo permisos de tipo 'accion'
     */
    public function scopeAccion($query)
    {
        return $query->where('type', 'accion');
    }

    /**
     * Scope: Permisos raíz (sin padre)
     */
    public function scopeRoot($query)
    {
        return $query->whereNull('permission_id');
    }

    /**
     * Obtener la jerarquía completa del permiso
     * Retorna: [módulo, submódulo, acción] o lo que tenga
     */
    public function getHierarchy(): array
    {
        $hierarchy = [];
        $current = $this;

        while ($current) {
            array_unshift($hierarchy, [
                'id' => $current->id,
                'name' => $current->name,
                'type' => $current->type,
                'description' => $current->description,
            ]);
            $current = $current->parent;
        }

        return $hierarchy;
    }

    /**
     * Obtener el nivel del permiso en la jerarquía
     * 1 = módulo, 2 = submódulo o acción directa, 3 = acción de submódulo
     */
    public function getLevel(): int
    {
        $level = 1;
        $current = $this->parent;

        while ($current) {
            $level++;
            $current = $current->parent;
        }

        return $level;
    }

    /**
     * Verificar si el permiso es seleccionable en el dashboard
     */
    public function isSelectable(): bool
    {
        if ($this->type !== 'accion') {
            return false;
        }

        return $this->attributes['selectable'] ?? true;
    }

    /**
     * Obtener el href si existe
     */
    public function getHref(): ?string
    {
        return $this->attributes['href'] ?? null;
    }

    /**
     * Obtener el icono si existe
     */
    public function getIcon(): ?string
    {
        return $this->attributes['icon'] ?? null;
    }

    /**
     * Verificar si es un permiso de módulo (raíz)
     */
    public function isModule(): bool
    {
        return $this->type === 'modulo' && $this->permission_id === null;
    }

    /**
     * Verificar si es un submódulo
     */
    public function isSubmodule(): bool
    {
        return $this->type === 'submodulo';
    }

    /**
     * Verificar si es una acción
     */
    public function isAction(): bool
    {
        return $this->type === 'accion';
    }
}
