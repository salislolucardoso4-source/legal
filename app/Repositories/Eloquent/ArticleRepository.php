<?php

namespace App\Repositories\Eloquent;

use App\Models\Article;
use App\Repositories\Contracts\ArticleRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ArticleRepository extends BaseRepository implements ArticleRepositoryInterface
{
    public function __construct(Article $model)
    {
        parent::__construct($model);
    }

    public function getPublished(int $perPage = 9, ?string $categorySlug = null): LengthAwarePaginator
    {
        $query = $this->model->published()->with('blogCategory');
        if ($categorySlug) {
            $query->whereHas('blogCategory', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }
        return $query->paginate($perPage);
    }

    public function getLatest(int $limit = 3): Collection
    {
        return $this->model->published()->with('blogCategory')->take($limit)->get();
    }

    public function findBySlug(string $slug): ?Article
    {
        return $this->model->with('blogCategory')->where('slug', $slug)->first();
    }

    public function incrementViews(int $id): void
    {
        $this->model->where('id', $id)->increment('views_count');
    }
}
