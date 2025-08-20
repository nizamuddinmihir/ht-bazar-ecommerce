<?php

namespace App\Repositories\Delivery;

interface DeliveryInterface
{
    public function all(?int $paginate = null, $stock_id = '');

    public function find($id);

    public function orderProductCheck($order_product_id);

    public function store($request, $purpose = 'delivery');

    public function update($request, $id);

    public function delete($id);

    public function activeProducts($id);

    public function remainAssign($stock);
}
