<?php

namespace App\Repositories\Eloquent;

use App\Models\PracticeArea;
use App\Repositories\Contracts\PracticeAreaRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PracticeAreaRepository extends BaseRepository implements PracticeAreaRepositoryInterface
{
    public function __construct(PracticeArea $model)
    {
        parent::__construct($model);
    }

    public function getActive(): Collection
    {
        return $this->model->where('is_active', true)->orderBy('sort_order', 'asc')->get();
    }

    public function getFeatured(): Collection
    {
        return $this->model->where('is_active', true)->where('is_featured', true)->orderBy('sort_order', 'asc')->get();
    }

    public function findBySlug(string $slug): ?PracticeArea
    {
        return $this->model->where('slug', $slug)->first();
    }
}
