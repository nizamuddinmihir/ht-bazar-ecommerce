<?php

namespace App\Repositories\Product;

interface ProductInterface
{
    public function all(?int $paginate = null, ?bool $status = true, bool $applyVisibility = false);

    public function get($id);

    public function findByPermalink(string $permalink);

    public function store($request);

    public function update($request, $id);

    public function delete($id);

    public function search();
}
