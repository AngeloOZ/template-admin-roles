<?php

namespace Modules\Shared\Infrastructure\Eloquent\Criteria;

use Illuminate\Database\Eloquent\Model;

interface CriterionInterface
{
    public function apply(Model $entity);
}
