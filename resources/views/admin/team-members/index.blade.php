@extends('admin.layouts.app')

@section('title', 'Advocates & Team')
@section('page_title', 'Partners & Legal Advocates')

@section('breadcrumb')
    <li class="breadcrumb-item active">Team</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-people text-success me-2"></i> Advocates Roster</h5>
                <span class="text-muted small">Manage partner bios, credentials, contact details, and specializations.</span>
            </div>
            <a href="{{ route('admin.team-members.create') }}" class="btn btn-success d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>Add Advocate</span>
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">Order</th>
                            <th style="width: 60px;">Photo</th>
                            <th>Full Name & Credentials</th>
                            <th>Role / Position</th>
                            <th>Email & Phone</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teamMembers as $member)
                            <tr>
                                <td class="fw-bold text-center">{{ $member->sort_order }}</td>
                                <td>
                                    <div class="rounded-circle overflow-hidden border shadow-sm" style="width: 44px; height: 44px;">
                                        <img src="{{ $member->photo ?? 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=200&auto=format&fit=crop' }}" alt="{{ $member->full_name }}" class="w-100 h-100" style="object-fit: cover;">
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $member->full_name }}</div>
                                    <div class="text-muted small">{{ Str::limit($member->trans('specialization'), 45) }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success">{{ $member->trans('role') }}</span>
                                </td>
                                <td class="small">
                                    <div><i class="bi bi-envelope text-muted me-1"></i> {{ $member->email ?? '-' }}</div>
                                    <div class="text-muted"><i class="bi bi-telephone text-muted me-1"></i> {{ $member->phone ?? '-' }}</div>
                                </td>
                                <td>
                                    @if($member->is_active)
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.team-members.edit', $member->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.team-members.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Delete this advocate profile?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">No advocates registered yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($teamMembers->hasPages())
            <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
                {{ $teamMembers->links() }}
            </div>
        @endif
    </div>
@endsection
