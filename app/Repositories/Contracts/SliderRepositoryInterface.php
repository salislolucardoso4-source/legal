<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface SliderRepositoryInterface extends BaseRepositoryInterface
{
    public function getActiveSliders(): Collection;
}
