<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Services\ArticleService;
use App\Services\BlogCategoryService;

class ArticleController extends Controller
{
    public function __construct(
        protected ArticleService $articleService,
        protected BlogCategoryService $blogCategoryService
    ) {}

    public function index()
    {
        $articles = $this->articleService->getPaginated(10);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = $this->blogCategoryService->getActiveCategories();
        return view('admin.articles.create', compact('categories'));
    }

    public function store(ArticleRequest $request)
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published', true);

        $this->articleService->create($data);

        return redirect()->route('admin.articles.index')->with('success', 'Article created successfully.');
    }

    public function edit(int $id)
    {
        $article = $this->articleService->getById($id);
        $categories = $this->blogCategoryService->getActiveCategories();
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function update(ArticleRequest $request, int $id)
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published', false);

        $this->articleService->update($id, $data);

        return redirect()->route('admin.articles.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->articleService->delete($id);
        return redirect()->route('admin.articles.index')->with('success', 'Article deleted successfully.');
    }
}
