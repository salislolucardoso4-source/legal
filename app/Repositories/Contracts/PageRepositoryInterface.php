<?php

namespace App\Repositories\Contracts;

use App\Models\Page;

interface PageRepositoryInterface extends BaseRepositoryInterface
{
    public function findBySlug(string $slug): ?Page;
}
