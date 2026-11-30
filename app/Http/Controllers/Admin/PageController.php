<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageRequest;
use App\Services\MenuService;
use App\Services\PageService;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function __construct(
        protected PageService $pageService,
        protected MenuService $menuService
    ) {}

    public function index()
    {
        $pages = $this->pageService->getPaginated(10);
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(PageRequest $request)
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published', true);

        $page = $this->pageService->create($data);

        // Optional quick add to menu
        if ($request->boolean('add_to_header_menu')) {
            $this->menuService->addPageToMenu($page->id, 'header');
        }

        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully.');
    }

    public function edit(int $id)
    {
        $page = $this->pageService->getById($id);
        return view('admin.pages.edit', compact('page'));
    }

    public function update(PageRequest $request, int $id)
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published', false);

        $this->pageService->update($id, $data);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->pageService->delete($id);
        return redirect()->route('admin.pages.index')->with('success', 'Page deleted successfully.');
    }

    public function addToMenu(Request $request, int $id)
    {
        $location = $request->input('location', 'header');
        $parentId = $request->input('parent_id') ? (int) $request->input('parent_id') : null;

        $this->menuService->addPageToMenu($id, $location, $parentId);

        return redirect()->route('admin.menus.index')->with('success', 'Page successfully added to menu.');
    }
}
