<?php

namespace Modules\Shared\Infrastructure\Eloquent\Models;

use Spatie\Permission\Models\Permission as ModelsPermission;

class Permission extends ModelsPermission
{
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'attributes' => 'json',
    ];

    public function childrens()
    {
        return $this->hasMany(Permission::class, 'permission_id', 'id');
    }
    public function parent()
    {
        return $this->belongsTo(Permission::class, 'permission_id', 'id');
    }
}
