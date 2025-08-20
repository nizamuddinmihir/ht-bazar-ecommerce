<?php

namespace App\Repositories\SocialIcon;

interface SocialIconInterface
{
    public function all($status = null, ?int $paginate = null);

    public function get($id);

    public function store($request);

    public function update($request);

    public function delete($id);
}
