<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface PartnerRepositoryInterface extends BaseRepositoryInterface
{
    public function getActivePartners(): Collection;
}
