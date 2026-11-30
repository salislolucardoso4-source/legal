<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PracticeAreaService;

class PracticeAreaController extends Controller
{
    public function __construct(
        protected PracticeAreaService $practiceAreaService
    ) {}

    public function index()
    {
        $practiceAreas = $this->practiceAreaService->getActive();
        return view('public.practice-areas.index', compact('practiceAreas'));
    }

    public function show(string $slug)
    {
        $practiceArea = $this->practiceAreaService->getBySlug($slug);
        if (!$practiceArea || !$practiceArea->is_active) {
            abort(404);
        }

        $otherPracticeAreas = $this->practiceAreaService->getActive()->where('id', '!=', $practiceArea->id)->take(5);

        return view('public.practice-areas.show', compact('practiceArea', 'otherPracticeAreas'));
    }
}
