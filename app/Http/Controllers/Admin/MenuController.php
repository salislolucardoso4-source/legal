<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MenuRequest;
use App\Models\Menu;
use App\Models\Page;
use App\Services\MenuService;
use App\Services\PageService;

class MenuController extends Controller
{
    public function __construct(
        protected MenuService $menuService,
        protected PageService $pageService
    ) {}

    public function index()
    {
        $headerMenus = Menu::where('location', 'header')->whereNull('parent_id')->with(['allChildren.page', 'page'])->orderBy('sort_order', 'asc')->get();
        $footerMenus = Menu::where('location', 'footer')->whereNull('parent_id')->with(['allChildren.page', 'page'])->orderBy('sort_order', 'asc')->get();
        $pages = Page::where('is_published', true)->get();
        $parentCandidates = Menu::whereNull('parent_id')->get();

        return view('admin.menus.index', compact('headerMenus', 'footerMenus', 'pages', 'parentCandidates'));
    }

    public function create()
    {
        $pages = Page::where('is_published', true)->get();
        $parentCandidates = Menu::whereNull('parent_id')->get();
        return view('admin.menus.create', compact('pages', 'parentCandidates'));
    }

    public function store(MenuRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $this->menuService->create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu item created successfully.');
    }

    public function edit(int $id)
    {
        $menu = $this->menuService->getById($id);
        $pages = Page::where('is_published', true)->get();
        $parentCandidates = Menu::whereNull('parent_id')->where('id', '!=', $id)->get();

        return view('admin.menus.edit', compact('menu', 'pages', 'parentCandidates'));
    }

    public function update(MenuRequest $request, int $id)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', false);

        $this->menuService->update($id, $data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu item updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->menuService->delete($id);
        return redirect()->route('admin.menus.index')->with('success', 'Menu item deleted successfully.');
    }
}
