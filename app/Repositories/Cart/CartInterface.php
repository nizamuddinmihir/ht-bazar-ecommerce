<?php

namespace App\Repositories\Cart;

use App\Models\Frontend\Cart;

interface CartInterface
{
    public function store($data);

    public function all();

    public function delete($id);

    public function clearUserCart($userId);
}
