@extends('admin.layouts.app')

@section('title', 'About Genny Legal Office')
@section('page_title', 'About Genny Legal Office Manager')

@section('breadcrumb')
    <li class="breadcrumb-item active">About Section</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-0 fw-bold text-dark">
                    <i class="bi bi-building-check text-success me-2"></i> Homepage About Sections
                </h5>
                <small class="text-muted">Manage the "About Genny Legal Office" section displayed on the frontpage (supports 4 languages).</small>
            </div>
            <a href="{{ route('admin.about-sections.create') }}" class="btn btn-success btn-sm fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Add About Section
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 110px;">Image</th>
                            <th>Heading & Tag</th>
                            <th>Highlights</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th class="text-end" style="width: 130px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aboutSections as $item)
                            <tr>
                                <td>
                                    <div class="rounded-2 overflow-hidden border shadow-sm" style="width: 96px; height: 60px;">
                                        <img src="{{ media_url($item->image_path, 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=400&auto=format&fit=crop') }}" alt="About Image" class="w-100 h-100" style="object-fit: cover;">
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success mb-1">{{ $item->trans('section_tag') ?: 'About Section' }}</span>
                                    <div class="fw-bold text-dark">{{ $item->trans('title') }}</div>
                                    <div class="small text-muted text-truncate" style="max-width: 340px;">
                                        {{ strip_tags($item->trans('description')) }}
                                    </div>
                                </td>
                                <td>
                                    <div class="small text-secondary">
                                        @for($i = 1; $i <= 4; $i++)
                                            @if($item->trans("feature_{$i}_title"))
                                                <span class="badge bg-light text-dark border me-1 mb-1">
                                                    <i class="bi bi-check2 text-success"></i> {{ $item->trans("feature_{$i}_title") }}
                                                </span>
                                            @endif
                                        @endfor
                                    </div>
                                </td>
                                <td>{{ $item->sort_order }}</td>
                                <td>
                                    @if($item->is_active)
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.about-sections.edit', $item->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.about-sections.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete this About section?');">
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
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No About sections found. Click "Add About Section" to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($aboutSections->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $aboutSections->links() }}
            </div>
        @endif
    </div>
@endsection
