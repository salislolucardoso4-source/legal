<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PracticeAreaRequest;
use App\Services\PracticeAreaService;

class PracticeAreaController extends Controller
{
    public function __construct(
        protected PracticeAreaService $practiceAreaService
    ) {}

    public function index()
    {
        $practiceAreas = $this->practiceAreaService->getPaginated(10);
        return view('admin.practice-areas.index', compact('practiceAreas'));
    }

    public function create()
    {
        return view('admin.practice-areas.create');
    }

    public function store(PracticeAreaRequest $request)
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured', true);
        $data['is_active'] = $request->boolean('is_active', true);

        $this->practiceAreaService->create($data);

        return redirect()->route('admin.practice-areas.index')->with('success', 'Practice Area created successfully.');
    }

    public function edit(int $id)
    {
        $practiceArea = $this->practiceAreaService->getById($id);
        return view('admin.practice-areas.edit', compact('practiceArea'));
    }

    public function update(PracticeAreaRequest $request, int $id)
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['is_active'] = $request->boolean('is_active', false);

        $this->practiceAreaService->update($id, $data);

        return redirect()->route('admin.practice-areas.index')->with('success', 'Practice Area updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->practiceAreaService->delete($id);
        return redirect()->route('admin.practice-areas.index')->with('success', 'Practice Area deleted successfully.');
    }
}
