<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\TestimonialService;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function __construct(
        protected TestimonialService $testimonialService
    ) {}

    public function index()
    {
        $testimonials = $this->testimonialService->getPaginated(10);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_company' => 'nullable|string|max:255',
            'client_avatar' => 'nullable|string|max:500',
            'client_position' => 'required|array',
            'client_position.en' => 'required|string',
            'content' => 'required|array',
            'content.en' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'sort_order' => 'nullable|integer',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $this->testimonialService->create($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Client testimonial created successfully.');
    }

    public function edit(int $id)
    {
        $testimonial = $this->testimonialService->getById($id);
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_company' => 'nullable|string|max:255',
            'client_avatar' => 'nullable|string|max:500',
            'client_position' => 'required|array',
            'client_position.en' => 'required|string',
            'content' => 'required|array',
            'content.en' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'sort_order' => 'nullable|integer',
        ]);

        $data['is_active'] = $request->boolean('is_active', false);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $this->testimonialService->update($id, $data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Client testimonial updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->testimonialService->delete($id);
        return redirect()->route('admin.testimonials.index')->with('success', 'Client testimonial deleted successfully.');
    }
}
