<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\BlogCategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    public function __construct(
        protected BlogCategoryService $blogCategoryService
    ) {}

    public function index()
    {
        $categories = $this->blogCategoryService->getPaginated(10);
        return view('admin.blog-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.blog-categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|array',
            'name.en' => 'required|string',
            'slug' => 'nullable|string|unique:blog_categories,slug',
            'description' => 'nullable|array',
            'sort_order' => 'nullable|integer',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']['en']);
        }

        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $this->blogCategoryService->create($data);

        return redirect()->route('admin.blog-categories.index')->with('success', 'Blog category created successfully.');
    }

    public function edit(int $id)
    {
        $category = $this->blogCategoryService->getById($id);
        return view('admin.blog-categories.edit', compact('category'));
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'name' => 'required|array',
            'name.en' => 'required|string',
            'slug' => 'nullable|string|unique:blog_categories,slug,' . $id,
            'description' => 'nullable|array',
            'sort_order' => 'nullable|integer',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']['en']);
        }

        $data['is_active'] = $request->boolean('is_active', false);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $this->blogCategoryService->update($id, $data);

        return redirect()->route('admin.blog-categories.index')->with('success', 'Blog category updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->blogCategoryService->delete($id);
        return redirect()->route('admin.blog-categories.index')->with('success', 'Blog category deleted successfully.');
    }
}
