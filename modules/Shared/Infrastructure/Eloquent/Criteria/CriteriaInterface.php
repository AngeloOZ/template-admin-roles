<?php

namespace Modules\Shared\Infrastructure\Eloquent\Criteria;

interface CriteriaInterface
{
    /**
     * Perform criteria operations
     *
     * @param Criterion[] ...$criteria
     * @return $this
     */
    public function withCriteria(...$criteria);
}
