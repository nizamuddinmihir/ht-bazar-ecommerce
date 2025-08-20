<?php

namespace App\Repositories\Order;

use App\Enums\OrderStatus;
use Illuminate\Http\Request;

interface OrderInterface
{
    public function store(array $data);

    public function all(?int $paginate = null, ?OrderStatus $status = null, $user_id = null);


    public function get($id);

    public function orderComplete(Request $request);

    public function failure(Request $request);

    public function cancel(Request $request);

    public function cartSessionRemove();
}
