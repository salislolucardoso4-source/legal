<?php

namespace App\Repositories\Contracts;

use App\Models\Article;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ArticleRepositoryInterface extends BaseRepositoryInterface
{
    public function getPublished(int $perPage = 9, ?string $categorySlug = null): LengthAwarePaginator;
    public function getLatest(int $limit = 3): Collection;
    public function findBySlug(string $slug): ?Article;
    public function incrementViews(int $id): void;
}
