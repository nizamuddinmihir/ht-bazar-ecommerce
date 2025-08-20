<?php

namespace App\Repositories\Product\Category;

interface CategoryInterface
{
    public function all(?int $paginate = null, ?bool $status = true, string $orderBy = 'id', string $sortBy = 'desc');

    public function get($id);

    public function store($request);

    public function update($request);

    public function delete($id);

    public function search();
}
