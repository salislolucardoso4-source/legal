<?php

namespace App\Services;

use App\Repositories\Contracts\TeamMemberRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TeamMemberService
{
    public function __construct(
        protected TeamMemberRepositoryInterface $teamMemberRepository
    ) {}

    public function getActive(): Collection
    {
        return $this->teamMemberRepository->getActive();
    }

    public function getPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return $this->teamMemberRepository->paginate($perPage);
    }

    public function getById(int $id)
    {
        return $this->teamMemberRepository->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->teamMemberRepository->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return $this->teamMemberRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->teamMemberRepository->delete($id);
    }
}
