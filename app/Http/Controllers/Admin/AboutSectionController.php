<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AboutSectionService;
use Illuminate\Http\Request;

class AboutSectionController extends Controller
{
    public function __construct(
        protected AboutSectionService $aboutSectionService
    ) {}

    public function index()
    {
        $aboutSections = $this->aboutSectionService->getPaginated(10);
        return view('admin.about-sections.index', compact('aboutSections'));
    }

    public function create()
    {
        return view('admin.about-sections.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('about', 'public');
            $data['image_path'] = asset('storage/' . $path);
        }

        unset($data['image_file']);

        $this->aboutSectionService->create($data);

        return redirect()->route('admin.about-sections.index')->with('success', 'About Genny Legal section created successfully.');
    }

    public function edit(int $id)
    {
        $aboutSection = $this->aboutSectionService->getById($id);
        return view('admin.about-sections.edit', compact('aboutSection'));
    }

    public function update(Request $request, int $id)
    {
        $data = $this->validateRequest($request);
        $data['is_active'] = $request->boolean('is_active', false);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('about', 'public');
            $data['image_path'] = asset('storage/' . $path);
        }

        unset($data['image_file']);

        $this->aboutSectionService->update($id, $data);

        return redirect()->route('admin.about-sections.index')->with('success', 'About Genny Legal section updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->aboutSectionService->delete($id);
        return redirect()->route('admin.about-sections.index')->with('success', 'About Genny Legal section deleted successfully.');
    }

    protected function validateRequest(Request $request): array
    {
        return $request->validate([
            'section_tag' => ['nullable', 'array'],
            'title' => ['required', 'array'],
            'title.en' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'array'],
            'image_path' => ['nullable', 'string', 'max:1000'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'badge_title' => ['nullable', 'array'],
            'badge_subtitle' => ['nullable', 'array'],
            'feature_1_title' => ['nullable', 'array'],
            'feature_1_desc' => ['nullable', 'array'],
            'feature_2_title' => ['nullable', 'array'],
            'feature_2_desc' => ['nullable', 'array'],
            'feature_3_title' => ['nullable', 'array'],
            'feature_3_desc' => ['nullable', 'array'],
            'feature_4_title' => ['nullable', 'array'],
            'feature_4_desc' => ['nullable', 'array'],
            'primary_btn_text' => ['nullable', 'array'],
            'primary_btn_url' => ['nullable', 'string', 'max:500'],
            'secondary_btn_text' => ['nullable', 'array'],
            'secondary_btn_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
