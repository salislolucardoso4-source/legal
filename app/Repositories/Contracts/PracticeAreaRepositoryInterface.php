<?php

namespace App\Repositories\Contracts;

use App\Models\PracticeArea;
use Illuminate\Database\Eloquent\Collection;

interface PracticeAreaRepositoryInterface extends BaseRepositoryInterface
{
    public function getActive(): Collection;
    public function getFeatured(): Collection;
    public function findBySlug(string $slug): ?PracticeArea;
}
