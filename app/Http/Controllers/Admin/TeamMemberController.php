<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeamMemberRequest;
use App\Services\TeamMemberService;

class TeamMemberController extends Controller
{
    public function __construct(
        protected TeamMemberService $teamMemberService
    ) {}

    public function index()
    {
        $teamMembers = $this->teamMemberService->getPaginated(10);
        return view('admin.team-members.index', compact('teamMembers'));
    }

    public function create()
    {
        return view('admin.team-members.create');
    }

    public function store(TeamMemberRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $this->teamMemberService->create($data);

        return redirect()->route('admin.team-members.index')->with('success', 'Advocate/Team member created successfully.');
    }

    public function edit(int $id)
    {
        $teamMember = $this->teamMemberService->getById($id);
        return view('admin.team-members.edit', compact('teamMember'));
    }

    public function update(TeamMemberRequest $request, int $id)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', false);

        $this->teamMemberService->update($id, $data);

        return redirect()->route('admin.team-members.index')->with('success', 'Advocate/Team member updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->teamMemberService->delete($id);
        return redirect()->route('admin.team-members.index')->with('success', 'Advocate/Team member deleted successfully.');
    }
}
