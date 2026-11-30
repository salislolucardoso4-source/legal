<?php

namespace App\Services;

use App\Repositories\Contracts\PartnerRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PartnerService
{
    public function __construct(
        protected PartnerRepositoryInterface $partnerRepository
    ) {}

    public function getActivePartners(): Collection
    {
        return $this->partnerRepository->getActivePartners();
    }

    public function getPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return $this->partnerRepository->paginate($perPage);
    }

    public function getById(int $id)
    {
        return $this->partnerRepository->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->partnerRepository->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return $this->partnerRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->partnerRepository->delete($id);
    }
}
