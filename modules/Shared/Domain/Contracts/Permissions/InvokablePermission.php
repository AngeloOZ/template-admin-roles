<?php

namespace Modules\Shared\Domain\Contracts\Permissions;

interface InvokablePermission
{
    public function __invoke(?int $moduleId = null, ?int $permissionId = null);
}
