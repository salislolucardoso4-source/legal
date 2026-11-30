<?php

namespace App\Services;

use App\Repositories\Contracts\SliderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class SliderService
{
    public function __construct(
        protected SliderRepositoryInterface $sliderRepository
    ) {}

    public function getActiveSliders(): Collection
    {
        return $this->sliderRepository->getActiveSliders();
    }

    public function getPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return $this->sliderRepository->paginate($perPage);
    }

    public function getById(int $id)
    {
        return $this->sliderRepository->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->sliderRepository->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return $this->sliderRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->sliderRepository->delete($id);
    }
}
