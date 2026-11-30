<?php

namespace App\Repositories\Contracts;

interface ContactMessageRepositoryInterface extends BaseRepositoryInterface
{
    public function getUnreadCount(): int;
    public function markAsRead(int $id): bool;
}
