<?php

namespace Modules\Shared\Infrastructure\Http\Traits;

use Carbon\Carbon;

trait ValidateFiltersMeilisearch
{
    private function filterManyByAndConditional(array $filters, array $car): bool
    {
        foreach ($filters as $filter) {
            $response = $this->filterByAndConditional($filter, $car);
            if (!$response) return false;
        }
        return true;
    }
    /**
     * Filter by or conditional
     *
     * @param array $filter
     * @param array $car
     * @return boolean
     */
    private function filterByOrConditional(array $filters, array $car): bool
    {
        return collect($filters)
            ->map(function ($filter) use ($car) {
                $value = isset($filter[3]) ? $this->formatterValue($car[$filter[0]], $filter[3]) : $car[$filter[0]];
                return $this->validate($value, $filter, $car);
            })
            ->contains(true);
    }
    /**
     * Validate a value against a filter
     *
     * @param mixed $value the value to validate
     * @param array $filter the filter to validate against
     * @param array $car the car array
     * @return bool true if valid, false otherwise
     */
    private function validate(mixed $value, array $filter, array $car): bool
    {
        return match ($filter[1]) {
            '>' => trim($value) > $filter[2],
            '<' => trim($value) < $filter[2],
            '>=' => trim($value) >= $filter[2],
            '<=' => trim($value) <= $filter[2],
            '=' => trim($value) == trim($filter[2]),
            'in' => in_array(trim($car[$filter[0]]), $filter[2]),
            default => false,
        };
    }

    /**
     * Filter by and conditional
     *
     * @param array $filter
     * @param array $car
     * @return boolean
     */
    private function filterByAndConditional(array $filter, array $car): bool
    {
        $value = $this->getValue($car, $filter);
        return match ($filter[1]) {
            '>' => $value > $filter[2],
            '<' => $value < $filter[2],
            '>=' => $value >= $filter[2],
            '<=' => $value <= $filter[2],
            '=' => $value == $filter[2],
            'in' => in_array($value, $filter[2]),
            default => false,
        };
    }
    /**
     * Get the value of a car attribute with optional formatter
     *
     * @param array $car
     * @param array $filter
     * @return mixed
     */
    private function getValue(array $car, array $filter): mixed
    {
        return isset($filter[3])
            ? $this->formatterValue($car[$filter[0]], $filter[3])
            : $car[$filter[0]];
    }

    /**
     * Format a date value according to a given formatter
     *
     * @param string $value the date value to format
     * @param string $formatter the formatter to use (e.g. "format", "formatLocalized", etc.)
     * @return string the formatted date value
     */
    private function formatterValue($value, $formatter)
    {
        return Carbon::parse($value)->{$formatter}();
    }
}
