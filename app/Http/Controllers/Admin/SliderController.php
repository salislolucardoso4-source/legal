<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SliderRequest;
use App\Services\SliderService;

class SliderController extends Controller
{
    public function __construct(
        protected SliderService $sliderService
    ) {}

    public function index()
    {
        $sliders = $this->sliderService->getPaginated(10);
        return view('admin.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.sliders.create');
    }

    public function store(SliderRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $this->sliderService->create($data);

        return redirect()->route('admin.sliders.index')->with('success', 'Hero slide created successfully.');
    }

    public function edit(int $id)
    {
        $slider = $this->sliderService->getById($id);
        return view('admin.sliders.edit', compact('slider'));
    }

    public function update(SliderRequest $request, int $id)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', false);

        $this->sliderService->update($id, $data);

        return redirect()->route('admin.sliders.index')->with('success', 'Hero slide updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->sliderService->delete($id);
        return redirect()->route('admin.sliders.index')->with('success', 'Hero slide deleted successfully.');
    }
}
