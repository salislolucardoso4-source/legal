<?php

namespace App\Services;

use App\Repositories\Contracts\TestimonialRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TestimonialService
{
    public function __construct(
        protected TestimonialRepositoryInterface $testimonialRepository
    ) {}

    public function getActiveTestimonials(): Collection
    {
        return $this->testimonialRepository->getActiveTestimonials();
    }

    public function getPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return $this->testimonialRepository->paginate($perPage);
    }

    public function getById(int $id)
    {
        return $this->testimonialRepository->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->testimonialRepository->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return $this->testimonialRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->testimonialRepository->delete($id);
    }
}
