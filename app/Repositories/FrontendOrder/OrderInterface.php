<?php

namespace App\Repositories\FrontendOrder;

interface OrderInterface
{
    public function store(array $data);
    public function orderComplete(array $data);
    public function failure(array $data);
    public function cancel(array $data);
    public function cartSessionRemove();
}
