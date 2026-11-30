<?php

namespace App\Services;

use App\Repositories\Contracts\BlogCategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BlogCategoryService
{
    public function __construct(
        protected BlogCategoryRepositoryInterface $blogCategoryRepository
    ) {}

    public function getActiveCategories(): Collection
    {
        return $this->blogCategoryRepository->getActiveCategories();
    }

    public function getPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return $this->blogCategoryRepository->paginate($perPage);
    }

    public function getById(int $id)
    {
        return $this->blogCategoryRepository->findOrFail($id);
    }

    public function findBySlug(string $slug)
    {
        return $this->blogCategoryRepository->findBySlug($slug);
    }

    public function create(array $data)
    {
        return $this->blogCategoryRepository->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return $this->blogCategoryRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->blogCategoryRepository->delete($id);
    }
}
