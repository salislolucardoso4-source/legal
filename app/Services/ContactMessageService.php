<?php

namespace App\Services;

use App\Repositories\Contracts\ContactMessageRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ContactMessageService
{
    public function __construct(
        protected ContactMessageRepositoryInterface $contactMessageRepository
    ) {}

    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->contactMessageRepository->paginate($perPage);
    }

    public function getUnreadCount(): int
    {
        return $this->contactMessageRepository->getUnreadCount();
    }

    public function getById(int $id)
    {
        $message = $this->contactMessageRepository->findOrFail($id);
        if ($message->status === 'unread') {
            $this->contactMessageRepository->markAsRead($id);
        }
        return $message;
    }

    public function create(array $data)
    {
        return $this->contactMessageRepository->create($data);
    }

    public function updateStatus(int $id, string $status, ?string $adminNotes = null): bool
    {
        $attributes = ['status' => $status];
        if ($adminNotes !== null) {
            $attributes['admin_notes'] = $adminNotes;
        }
        return $this->contactMessageRepository->update($id, $attributes);
    }

    public function delete(int $id): bool
    {
        return $this->contactMessageRepository->delete($id);
    }
}
