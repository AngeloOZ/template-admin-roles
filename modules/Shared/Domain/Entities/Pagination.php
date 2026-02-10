<?php

namespace Modules\Shared\Domain\Entities;

use Modules\Shared\Domain\Traits\ArrayConvertibleTrait;

class Pagination
{
    use ArrayConvertibleTrait;

    private $data;
    private $links;
    private $perPage;
    private $from;
    private $to;
    private $total;
    private $currentPage;
    private $lastPage;
    private $nextPageUrl;
    private $prevPageUrl;
    private $firstPageUrl;
    private $lastPageUrl;
    private $path;

    public function __construct(
        $data,
        $links,
        $perPage,
        $from,
        $to,
        $total,
        $currentPage,
        $lastPage,
        $nextPageUrl,
        $prevPageUrl,
        $firstPageUrl,
        $lastPageUrl,
        $path
    ) {
        $this->data = $data;
        $this->links = $links;
        $this->perPage = $perPage;
        $this->from = $from;
        $this->to = $to;
        $this->total = $total;
        $this->currentPage = $currentPage;
        $this->lastPage = $lastPage;
        $this->nextPageUrl = $nextPageUrl;
        $this->prevPageUrl = $prevPageUrl;
        $this->firstPageUrl = $firstPageUrl;
        $this->lastPageUrl = $lastPageUrl;
        $this->path = $path;
    }

    public function getData()
    {
        return $this->data;
    }

    public function setData($data)
    {
        $this->data = $data;
    }

    public function getLinks()
    {
        return $this->links;
    }

    public function setLinks($links)
    {
        $this->links = $links;
    }

    public function getPerPage()
    {
        return $this->perPage;
    }

    public function setPerPage($perPage)
    {
        $this->perPage = $perPage;
    }

    public function getFrom()
    {
        return $this->from;
    }

    public function setFrom($from)
    {
        $this->from = $from;
    }

    public function getTo()
    {
        return $this->to;
    }

    public function setTo($to)
    {
        $this->to = $to;
    }

    public function getTotal()
    {
        return $this->total;
    }

    public function setTotal($total)
    {
        $this->total = $total;
    }

    public function getCurrentPage()
    {
        return $this->currentPage;
    }

    public function setCurrentPage($currentPage)
    {
        $this->currentPage = $currentPage;
    }

    public function getLastPage()
    {
        return $this->lastPage;
    }

    public function setLastPage($lastPage)
    {
        $this->lastPage = $lastPage;
    }

    public function getNextPageUrl()
    {
        return $this->nextPageUrl;
    }

    public function setNextPageUrl($nextPageUrl)
    {
        $this->nextPageUrl = $nextPageUrl;
    }

    public function getPrevPageUrl()
    {
        return $this->prevPageUrl;
    }

    public function setPrevPageUrl($prevPageUrl)
    {
        $this->prevPageUrl = $prevPageUrl;
    }

    public function getFirstPageUrl()
    {
        return $this->firstPageUrl;
    }

    public function setFirstPageUrl($firstPageUrl)
    {
        $this->firstPageUrl = $firstPageUrl;
    }

    public function getLastPageUrl()
    {
        return $this->lastPageUrl;
    }

    public function setLastPageUrl($lastPageUrl)
    {
        $this->lastPageUrl = $lastPageUrl;
    }

    public function getPath()
    {
        return $this->path;
    }

    public function setPath($path)
    {
        $this->path = $path;
    }
}
