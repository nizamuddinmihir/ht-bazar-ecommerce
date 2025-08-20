<?php

namespace Modules\Section\Repositories;

interface SectionInterface
{
    public function getFind($type);

    public function update($request);
}
