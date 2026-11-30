<?php

namespace App\Repositories\Eloquent;

use App\Models\ContactMessage;
use App\Repositories\Contracts\ContactMessageRepositoryInterface;

class ContactMessageRepository extends BaseRepository implements ContactMessageRepositoryInterface
{
    public function __construct(ContactMessage $model)
    {
        parent::__construct($model);
    }

    public function getUnreadCount(): int
    {
        return $this->model->where('status', 'unread')->count();
    }

    public function markAsRead(int $id): bool
    {
        return $this->update($id, ['status' => 'read']);
    }
}
