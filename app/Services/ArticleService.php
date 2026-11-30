<?php

namespace App\Services;

use App\Repositories\Contracts\ArticleRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ArticleService
{
    public function __construct(
        protected ArticleRepositoryInterface $articleRepository
    ) {}

    public function getPublished(int $perPage = 9, ?string $categorySlug = null): LengthAwarePaginator
    {
        return $this->articleRepository->getPublished($perPage, $categorySlug);
    }

    public function getLatest(int $limit = 3)
    {
        return $this->articleRepository->getLatest($limit);
    }

    public function getPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return $this->articleRepository->paginate($perPage);
    }

    public function getById(int $id)
    {
        return $this->articleRepository->findOrFail($id);
    }

    public function getBySlug(string $slug)
    {
        $article = $this->articleRepository->findBySlug($slug);
        if ($article) {
            $this->articleRepository->incrementViews($article->id);
        }
        return $article;
    }

    public function create(array $data)
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']['en'] ?? 'article-' . time());
        }
        if (!empty($data['is_published']) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        return $this->articleRepository->create($data);
    }

    public function update(int $id, array $data): bool
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']['en'] ?? 'article-' . time());
        }
        if (!empty($data['is_published']) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        return $this->articleRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->articleRepository->delete($id);
    }
}
