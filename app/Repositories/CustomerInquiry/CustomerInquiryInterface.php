<?php

namespace App\Repositories\CustomerInquiry;

interface CustomerInquiryInterface
{
    public function all(?int $paginate = null);

    public function find($id);

    public function store($request);

    public function delete($id);
}
