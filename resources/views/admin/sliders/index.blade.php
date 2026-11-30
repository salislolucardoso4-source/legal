@extends('admin.layouts.app')

@section('title', 'Hero Slider Manager')
@section('page_title', 'Hero Header Sliders (Revolution-Style)')

@section('breadcrumb')
    <li class="breadcrumb-item active">Hero Sliders</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-images text-success me-2"></i> Active Revolution Sliders</h5>
                <span class="text-muted small">Manage layered slides, animations, CTA buttons, and background images.</span>
            </div>
            <a href="{{ route('admin.sliders.create') }}" class="btn btn-success d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>Add Slide</span>
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">Order</th>
                            <th style="width: 140px;">Preview</th>
                            <th>Slide Layer Details (Title & Subtitle)</th>
                            <th>Layer Alignment & Animation</th>
                            <th>CTA Buttons</th>
                            <th>Status</th>
                            <th class="text-end" style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sliders as $slider)
                            <tr>
                                <td class="fw-bold text-center">{{ $slider->sort_order }}</td>
                                <td>
                                    <div class="rounded-2 overflow-hidden border shadow-sm" style="width: 110px; height: 60px;">
                                        <img src="{{ $slider->bg_image ?? 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=400&auto=format&fit=crop' }}" alt="Slide" class="w-100 h-100" style="object-fit: cover;">
                                    </div>
                                </td>
                                <td>
                                    @if(!empty($slider->trans('badge_text')))
                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle small mb-1">{{ $slider->trans('badge_text') }}</span>
                                    @endif
                                    <div class="fw-bold text-dark">{{ $slider->trans('title') }}</div>
                                    <div class="text-muted small">{{ Str::limit($slider->trans('subtitle'), 60) }}</div>
                                </td>
                                <td>
                                    <div><span class="badge bg-light text-dark border">Align: {{ ucfirst($slider->layer_alignment) }}</span></div>
                                    <div class="mt-1"><span class="badge bg-light text-primary border">Anim: {{ $slider->layer_animation }}</span></div>
                                </td>
                                <td class="small">
                                    @if(!empty($slider->trans('cta_button_text')))
                                        <div class="text-success"><i class="bi bi-arrow-right-circle me-1"></i> {{ $slider->trans('cta_button_text') }}</div>
                                    @endif
                                    @if(!empty($slider->trans('secondary_button_text')))
                                        <div class="text-muted"><i class="bi bi-link-45deg me-1"></i> {{ $slider->trans('secondary_button_text') }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($slider->is_active)
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" onsubmit="return confirm('Delete this hero slide?');" class="d-inline">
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
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-images fs-2 d-block mb-2"></i>
                                    No slides created yet. Click "Add Slide" to build your first revolution-style slide.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($sliders->hasPages())
            <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
                {{ $sliders->links() }}
            </div>
        @endif
    </div>
@endsection
