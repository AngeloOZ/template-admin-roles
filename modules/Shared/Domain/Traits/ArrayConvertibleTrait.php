<?php

namespace Modules\Shared\Domain\Traits;

use Modules\Shared\Domain\Utils\EntitiesToArray;

trait ArrayConvertibleTrait
{
    /**
     * Convert entity into plain php array
     *
     * @return array
     */
    public function toArray(): array
    {
        $data = get_object_vars($this);

        foreach ($data as &$value) {
            if (is_object($value) && method_exists($value, 'toArray')) {
                $value = $value->toArray();
            } elseif (is_array($value) && !$this->isAssociativeArray($value)) {
                $value = (new EntitiesToArray($value))->execute();
            }
        }

        return array_filter($data, function ($item) {
            return $item !== null;
        });
    }

    private function isAssociativeArray(array $array): bool
    {
        if (empty($array)) {
            return false;
        }
        return array_keys($array) !== range(0, count($array) - 1);
    }
}
