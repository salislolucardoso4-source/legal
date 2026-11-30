<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PartnerService;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function __construct(
        protected PartnerService $partnerService
    ) {}

    public function index()
    {
        $partners = $this->partnerService->getPaginated(10);
        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'logo_path' => 'nullable|string|max:500',
            'website_url' => 'nullable|url|max:500',
            'category' => 'nullable|array',
            'description' => 'nullable|array',
            'sort_order' => 'nullable|integer',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $this->partnerService->create($data);

        return redirect()->route('admin.partners.index')->with('success', 'Partner created successfully.');
    }

    public function edit(int $id)
    {
        $partner = $this->partnerService->getById($id);
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'logo_path' => 'nullable|string|max:500',
            'website_url' => 'nullable|url|max:500',
            'category' => 'nullable|array',
            'description' => 'nullable|array',
            'sort_order' => 'nullable|integer',
        ]);

        $data['is_active'] = $request->boolean('is_active', false);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $this->partnerService->update($id, $data);

        return redirect()->route('admin.partners.index')->with('success', 'Partner updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->partnerService->delete($id);
        return redirect()->route('admin.partners.index')->with('success', 'Partner deleted successfully.');
    }
}
