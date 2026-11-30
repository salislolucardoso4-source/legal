<?php

namespace App\Services;

use App\Repositories\Contracts\PracticeAreaRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class PracticeAreaService
{
    public function __construct(
        protected PracticeAreaRepositoryInterface $practiceAreaRepository
    ) {}

    public function getActive(): Collection
    {
        return $this->practiceAreaRepository->getActive();
    }

    public function getFeatured(): Collection
    {
        return $this->practiceAreaRepository->getFeatured();
    }

    public function getPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return $this->practiceAreaRepository->paginate($perPage);
    }

    public function getById(int $id)
    {
        return $this->practiceAreaRepository->findOrFail($id);
    }

    public function getBySlug(string $slug)
    {
        return $this->practiceAreaRepository->findBySlug($slug);
    }

    public function create(array $data)
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']['en'] ?? 'service-' . time());
        }
        return $this->practiceAreaRepository->create($data);
    }

    public function update(int $id, array $data): bool
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']['en'] ?? 'service-' . time());
        }
        return $this->practiceAreaRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->practiceAreaRepository->delete($id);
    }
}
