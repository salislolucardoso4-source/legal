<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface BlogCategoryRepositoryInterface extends BaseRepositoryInterface
{
    public function getActiveCategories(): Collection;
    public function findBySlug(string $slug);
}
