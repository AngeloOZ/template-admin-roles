<?php

namespace Modules\Shared\Infrastructure\Http\Traits;

use Modules\Shared\Domain\Utils\EntitiesToArray;

use function PHPUnit\Framework\isArray;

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

    private function isAssociativeArray(array $array)
    {
        $keys = array_keys($array);
        return $keys !== range(0, count($array) - 1);
    }

    public function filterNullValues(array $array): array
    {
        if (!isArray($array)) {
            return $array;
        }

        return array_filter($array, function ($item) {
            return $item !== null;
        });
    }
}
