<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface MenuRepositoryInterface extends BaseRepositoryInterface
{
    public function getHeaderMenus(): Collection;
    public function getFooterMenus(): Collection;
    public function getTree(): Collection;
}
