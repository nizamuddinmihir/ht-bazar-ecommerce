<?php

namespace App\Repositories\Product\SubCategory;

interface SubCategoryInterface
{
    public function all(int $paginate = null );

    public function get($id);

    public function store($request);

    public function update($request);

    public function delete($id);
}
