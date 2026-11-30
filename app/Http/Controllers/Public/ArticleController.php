<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\ArticleService;
use App\Services\BlogCategoryService;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct(
        protected ArticleService $articleService,
        protected BlogCategoryService $blogCategoryService
    ) {}

    public function index(Request $request)
    {
        $selectedCategory = $request->query('category');
        $articles = $this->articleService->getPublished(9, $selectedCategory);
        $categories = $this->blogCategoryService->getActiveCategories();

        return view('public.articles.index', compact('articles', 'categories', 'selectedCategory'));
    }

    public function show(string $slug)
    {
        $article = $this->articleService->getBySlug($slug);
        if (!$article || !$article->is_published) {
            abort(404);
        }

        $latestArticles = $this->articleService->getLatest(3)->where('id', '!=', $article->id);
        $categories = $this->blogCategoryService->getActiveCategories();

        return view('public.articles.show', compact('article', 'latestArticles', 'categories'));
    }
}
