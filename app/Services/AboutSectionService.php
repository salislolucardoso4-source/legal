<?php

namespace App\Services;

use App\Models\AboutSection;
use App\Repositories\Contracts\AboutSectionRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class AboutSectionService
{
    public function __construct(
        protected AboutSectionRepositoryInterface $aboutSectionRepository
    ) {}

    public function getActiveAbout(): ?AboutSection
    {
        return $this->aboutSectionRepository->getActiveAbout();
    }

    public function getPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return AboutSection::orderBy('sort_order')->orderBy('id')->paginate($perPage);
    }

    public function getById(int $id): AboutSection
    {
        return $this->aboutSectionRepository->findOrFail($id);
    }

    public function create(array $data): AboutSection
    {
        return $this->aboutSectionRepository->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return $this->aboutSectionRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->aboutSectionRepository->delete($id);
    }
}
