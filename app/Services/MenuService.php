<?php

namespace App\Services;

use App\Repositories\Contracts\MenuRepositoryInterface;
use App\Repositories\Contracts\PageRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MenuService
{
    public function __construct(
        protected MenuRepositoryInterface $menuRepository,
        protected PageRepositoryInterface $pageRepository
    ) {}

    public function getHeaderMenus(): Collection
    {
        return $this->menuRepository->getHeaderMenus();
    }

    public function getFooterMenus(): Collection
    {
        return $this->menuRepository->getFooterMenus();
    }

    public function getTree(): Collection
    {
        return $this->menuRepository->getTree();
    }

    public function getById(int $id)
    {
        return $this->menuRepository->findOrFail($id);
    }

    public function create(array $data)
    {
        // If type is page, ensure page_id is set
        if (($data['type'] ?? '') === 'page' && !empty($data['page_id'])) {
            $data['custom_url'] = null;
        }

        return $this->menuRepository->create($data);
    }

    public function addPageToMenu(int $pageId, string $location = 'header', ?int $parentId = null)
    {
        $page = $this->pageRepository->findOrFail($pageId);

        return $this->menuRepository->create([
            'title' => $page->title,
            'type' => 'page',
            'page_id' => $page->id,
            'location' => $location,
            'parent_id' => $parentId,
            'sort_order' => 10,
            'is_active' => true,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        if (($data['type'] ?? '') === 'page' && !empty($data['page_id'])) {
            $data['custom_url'] = null;
        }

        return $this->menuRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->menuRepository->delete($id);
    }
}
