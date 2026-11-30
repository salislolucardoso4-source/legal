<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PageService;

class PageController extends Controller
{
    public function __construct(
        protected PageService $pageService
    ) {}

    public function show(string $slug)
    {
        $page = $this->pageService->getBySlug($slug);
        if (!$page || !$page->is_published) {
            abort(404);
        }

        return view('public.pages.show', compact('page'));
    }
}
