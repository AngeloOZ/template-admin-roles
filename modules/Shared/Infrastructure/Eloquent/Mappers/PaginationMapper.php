<?php

namespace Modules\Shared\Infrastructure\Eloquent\Mappers;

use Modules\Shared\Domain\Entities\Pagination;

class PaginationMapper
{
    /**
     * Maps eloquent pagination to PaginationEntity
     *
     * @param LengthAwarePaginator $pagination
     * @param ModelMapperAbstract $mapper
     * @return Pagination
     */
    public static function toEntity($pagination, $mapper): Pagination
    {
        $items = $mapper->toEntities($pagination->items());
        $links = $pagination->linkCollection() ?? [];

        return new Pagination(
            $items,
            self::links($links),
            $pagination->perPage(),
            $pagination->firstItem(),
            $pagination->lastItem(),
            $pagination->total(),
            $pagination->currentPage(),
            $pagination->lastPage(),
            $pagination->nextPageUrl(),
            $pagination->previousPageUrl(),
            $pagination->url(1),
            $pagination->url($pagination->lastPage()),
            $pagination->path()
        );
    }

    private static function links($linkCollection)
    {
        $links = [];
        foreach ($linkCollection as $link) {
            array_push($links, [
                'url' => $link['url'],
                'label' => $link['label'],
                'active' => $link['active']
            ]);
        }

        return $links;
    }
}
