<?php

namespace App\Services;

use App\Repositories\Contracts\PageRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class PageService
{
    public function __construct(
        protected PageRepositoryInterface $pageRepository
    ) {}

    public function getPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return $this->pageRepository->paginate($perPage);
    }

    public function getAllPublished()
    {
        return $this->pageRepository->all();
    }

    public function getById(int $id)
    {
        return $this->pageRepository->findOrFail($id);
    }

    public function getBySlug(string $slug)
    {
        return $this->pageRepository->findBySlug($slug);
    }

    public function create(array $data)
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']['en'] ?? 'page-' . time());
        }
        return $this->pageRepository->create($data);
    }

    public function update(int $id, array $data): bool
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']['en'] ?? 'page-' . time());
        }
        return $this->pageRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->pageRepository->delete($id);
    }
}
