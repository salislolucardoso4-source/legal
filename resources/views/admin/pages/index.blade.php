@extends('admin.layouts.app')

@section('title', 'Dynamic Pages')
@section('page_title', 'Dynamic Pages Manager')

@section('breadcrumb')
    <li class="breadcrumb-item active">Pages</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-file-earmark-text text-success me-2"></i> Custom Dynamic Pages</h5>
                <span class="text-muted small">Manage institutional pages, about us, retainer plans, policy, and compliance.</span>
            </div>
            <a href="{{ route('admin.pages.create') }}" class="btn btn-success d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>Create Page</span>
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Page Title & URL Slug</th>
                            <th>Template</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pages as $page)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $page->trans('title') }}</div>
                                    <div class="small">
                                        <a href="{{ route('public.page', $page->slug) }}" target="_blank" class="text-success text-decoration-none">
                                            <code>/page/{{ $page->slug }}</code> <i class="bi bi-box-arrow-up-right small"></i>
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ ucfirst($page->template ?? 'default') }}</span>
                                </td>
                                <td>
                                    @if($page->is_published)
                                        <span class="badge bg-success-subtle text-success">Published</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $page->created_at->format('M d, Y') }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        <!-- Quick Add to Header Menu Button -->
                                        <form action="{{ route('admin.pages.add-to-menu', $page->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="location" value="header">
                                            <button type="submit" class="btn btn-sm btn-outline-info" title="Add directly to Header Menu">
                                                <i class="bi bi-plus-circle"></i> Add to Menu
                                            </button>
                                        </form>

                                        <a href="{{ route('admin.pages.edit', $page->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.pages.destroy', $page->id) }}" method="POST" onsubmit="return confirm('Delete this dynamic page?');" class="d-inline">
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
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-file-earmark-x fs-2 d-block mb-2"></i>
                                    No dynamic pages created yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($pages->hasPages())
            <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
                {{ $pages->links() }}
            </div>
        @endif
    </div>
@endsection
