@extends('admin.layouts.app')

@section('title', 'Client Testimonials')
@section('page_title', 'Client Testimonials & Feedback')

@section('breadcrumb')
    <li class="breadcrumb-item active">Testimonials</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-chat-square-quote text-success me-2"></i> Client Testimonial Records</h5>
            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-success btn-sm fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Add New Testimonial
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">Avatar</th>
                            <th>Client Info</th>
                            <th>Testimonial Preview</th>
                            <th>Rating</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th class="text-end" style="width: 130px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($testimonials as $testi)
                            <tr>
                                <td>
                                    <div class="rounded-circle overflow-hidden border shadow-sm" style="width: 44px; height: 44px;">
                                        <img src="{{ $testi->client_avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($testi->client_name) . '&background=15803d&color=fff' }}" alt="{{ $testi->client_name }}" class="w-100 h-100" style="object-fit: cover;">
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $testi->client_name }}</div>
                                    <div class="small text-muted">
                                        {{ $testi->trans('client_position') }} 
                                        @if($testi->client_company) &bull; <span class="fw-semibold">{{ $testi->client_company }}</span> @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="small text-secondary" style="max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        &ldquo;{{ $testi->trans('content') }}&rdquo;
                                    </div>
                                </td>
                                <td>
                                    <div class="text-warning small">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $testi->rating ? '-fill' : '' }}"></i>
                                        @endfor
                                        <span class="text-dark fw-bold ms-1">({{ $testi->rating }})</span>
                                    </div>
                                </td>
                                <td>{{ $testi->sort_order }}</td>
                                <td>
                                    @if($testi->is_active)
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.testimonials.edit', $testi->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Testimonial">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.testimonials.destroy', $testi->id) }}" method="POST" onsubmit="return confirm('Delete this client testimonial?');">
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
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No testimonials recorded yet. Click "Add New Testimonial" to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($testimonials->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $testimonials->links() }}
            </div>
        @endif
    </div>
@endsection
