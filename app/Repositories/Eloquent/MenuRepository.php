<?php

namespace App\Repositories\Eloquent;

use App\Models\Menu;
use App\Repositories\Contracts\MenuRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MenuRepository extends BaseRepository implements MenuRepositoryInterface
{
    public function __construct(Menu $model)
    {
        parent::__construct($model);
    }

    public function getHeaderMenus(): Collection
    {
        return $this->model->where('location', 'header')
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->with(['children' => function ($q) {
                $q->where('is_active', true)->orderBy('sort_order', 'asc')->with('page');
            }, 'page'])
            ->orderBy('sort_order', 'asc')
            ->get();
    }

    public function getFooterMenus(): Collection
    {
        return $this->model->where('location', 'footer')
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->with(['children' => function ($q) {
                $q->where('is_active', true)->orderBy('sort_order', 'asc')->with('page');
            }, 'page'])
            ->orderBy('sort_order', 'asc')
            ->get();
    }

    public function getTree(): Collection
    {
        return $this->model->whereNull('parent_id')
            ->with(['allChildren.page', 'page'])
            ->orderBy('location', 'asc')
            ->orderBy('sort_order', 'asc')
            ->get();
    }
}
