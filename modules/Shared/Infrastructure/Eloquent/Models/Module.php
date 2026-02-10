<?php

namespace Modules\Shared\Infrastructure\Eloquent\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Module extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
    ];
    public function permissions()
    {
        return $this->hasMany(Permission::class);
    }
    public function module()
    {
        return $this->hasOne(Permission::class, 'module_id', 'id')
            ->where('type', 'modulo');
    }
    static function validateHasPermissionsByCriteria(Builder $query)
    {
        return $query->whereIn('type', ['submodulo', 'modulo']);
    }
    static function getModuleAtributtes($query, $column)
    {
        return $query->select($column);
    }
    static function getChildrensByModule($query)
    {
        return $query
            ->with(['childrens' => fn ($query) => $query->whereNotIn('type', ['accion'])])
            ->select(
                'id',
                'name as permission',
                'description as name',
                'type',
                'permission_id',
                'attributes->href as href',
                'attributes->icon as icon',
                DB::raw('false as current,false as visible')
            )
            ->whereIn('type', ['submodulo']);
    }
    static function getChildrensByPermission($query)
    {
        return $query
            ->with('childrens')
            ->select(
                'id',
                DB::raw("false as selected"),
                'name',
                'description',
                'type',
                'module_id',
                'permission_id',
                'attributes->href as href',
                'attributes->icon as icon',
                'attributes->selectable as seleccionable',
            )
            ->whereIn('type', ['submodulo', 'accion']);
    }
}
