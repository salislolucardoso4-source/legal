@extends('admin.layouts.app')

@section('title', 'Partners & Clients')
@section('page_title', 'Partners & Institutional Clients')

@section('breadcrumb')
    <li class="breadcrumb-item active">Partners</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-handshake text-success me-2"></i> Partner & Client Directory</h5>
            <a href="{{ route('admin.partners.create') }}" class="btn btn-success btn-sm fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Add New Partner
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 100px;">Logo</th>
                            <th>Partner Name</th>
                            <th>Category / Sector</th>
                            <th>Website</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th class="text-end" style="width: 130px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($partners as $partner)
                            <tr>
                                <td>
                                    <div class="p-1 bg-white border rounded shadow-sm d-flex align-items-center justify-content-center" style="width: 80px; height: 48px;">
                                        @if($partner->logo_path)
                                            <img src="{{ $partner->logo_path }}" alt="{{ $partner->name }}" style="max-height: 40px; max-width: 72px; object-fit: contain;">
                                        @else
                                            <span class="text-muted fw-bold small">{{ Str::limit($partner->name, 8) }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $partner->name }}</div>
                                    @if($partner->description)
                                        <div class="small text-muted text-truncate" style="max-width: 280px;">
                                            {{ $partner->trans('description') }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        {{ $partner->trans('category') ?? 'Institutional Partner' }}
                                    </span>
                                </td>
                                <td>
                                    @if($partner->website_url)
                                        <a href="{{ $partner->website_url }}" target="_blank" class="text-success text-decoration-none small d-inline-flex align-items-center gap-1">
                                            <i class="bi bi-box-arrow-up-right"></i> {{ parse_url($partner->website_url, PHP_URL_HOST) ?? $partner->website_url }}
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>{{ $partner->sort_order }}</td>
                                <td>
                                    @if($partner->is_active)
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.partners.edit', $partner->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Partner">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST" onsubmit="return confirm('Delete this partner entry?');">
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
                                    No partners or institutional clients recorded. Click "Add New Partner" to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($partners->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $partners->links() }}
            </div>
        @endif
    </div>
@endsection
