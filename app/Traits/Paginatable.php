<?php

namespace App\Traits;

trait Paginatable
{
    /**
     * @var int
     */
    private int $pageSizeLimit = 100;

    public function getPerPage():int
    {
        $pageSize = request('per_size', 10);
        return min($pageSize, $this->pageSizeLimit);
    }
}
