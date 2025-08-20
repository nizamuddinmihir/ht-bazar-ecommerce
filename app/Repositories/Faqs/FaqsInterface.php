<?php

namespace App\Repositories\Faqs;

interface FaqsInterface
{
    public function all(int $paginate = null, int $status = null);

    public function get($id);

    public function store($request);

    public function update($request);

    public function delete($id);
}
