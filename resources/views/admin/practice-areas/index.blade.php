@extends('admin.layouts.app')

@section('title', 'Practice Areas')
@section('page_title', 'Legal Practice Areas & Services')

@section('breadcrumb')
    <li class="breadcrumb-item active">Practice Areas</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-briefcase text-success me-2"></i> Core Practice Disciplines</h5>
                <span class="text-muted small">Manage institutional service tracks, categories, icons, and detailed content.</span>
            </div>
            <a href="{{ route('admin.practice-areas.create') }}" class="btn btn-success d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>Add Practice Area</span>
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">Order</th>
                            <th style="width: 60px;">Icon</th>
                            <th>Service Title & Category</th>
                            <th>Summary / Excerpt</th>
                            <th>Featured</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($practiceAreas as $pa)
                            <tr>
                                <td class="fw-bold text-center">{{ $pa->sort_order }}</td>
                                <td>
                                    <div class="bg-success-subtle text-success rounded p-2 text-center" style="width: 40px; height: 40px;">
                                        <i class="bi {{ $pa->icon }} fs-5"></i>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $pa->trans('title') }}</div>
                                    <span class="badge bg-light text-success border border-success-subtle small">{{ $pa->trans('category') ?? 'Legal Service' }}</span>
                                    <div class="small text-muted mt-1">Slug: <code>{{ $pa->slug }}</code></div>
                                </td>
                                <td>
                                    <div class="small text-muted" style="line-height: 1.5; max-width: 320px;">
                                        {{ Str::limit($pa->trans('excerpt'), 95) }}
                                    </div>
                                </td>
                                <td>
                                    @if($pa->is_featured)
                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle">Featured</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($pa->is_active)
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('public.practice-area', $pa->slug) }}" target="_blank" class="btn btn-sm btn-outline-info" title="Preview Public Page">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.practice-areas.edit', $pa->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.practice-areas.destroy', $pa->id) }}" method="POST" onsubmit="return confirm('Delete this practice area?');" class="d-inline">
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
                                <td colspan="7" class="text-center py-5 text-muted">No practice areas registered yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($practiceAreas->hasPages())
            <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
                {{ $practiceAreas->links() }}
            </div>
        @endif
    </div>
@endsection
