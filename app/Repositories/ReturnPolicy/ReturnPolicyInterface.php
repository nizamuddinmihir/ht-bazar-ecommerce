<?php

namespace App\Repositories\ReturnPolicy;

interface ReturnPolicyInterface
{
    public function all(?int $paginate = null, ?int $status = null);

    public function get($id);

    public function store($request);

    public function update($request);

    public function delete($id);
}
