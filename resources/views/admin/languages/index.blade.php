@extends('admin.layouts.app')

@section('title', 'Languages & Flags')
@section('page_title', 'Languages & Flag Dropdown Manager')

@section('breadcrumb')
    <li class="breadcrumb-item active">Languages & Flags</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-0 fw-bold text-dark">
                    <i class="bi bi-translate text-success me-2"></i> Active Languages & Country Flags
                </h5>
                <small class="text-muted">Manage languages displayed in the public website Flag Dropdown switcher.</small>
            </div>
            <a href="{{ route('admin.languages.create') }}" class="btn btn-success btn-sm fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Add New Language
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">Flag</th>
                            <th>Language Name</th>
                            <th>Locale Code</th>
                            <th>Subtitle / Region</th>
                            <th>Default</th>
                            <th>Sort Order</th>
                            <th>Status</th>
                            <th class="text-end" style="width: 130px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($languages as $lang)
                            <tr>
                                <td>
                                    <div class="d-inline-flex align-items-center justify-content-center p-1 bg-light border rounded">
                                        @include('public.partials.flag-icon', [
                                            'flagCode' => $lang->flag_code,
                                            'flagImage' => $lang->flag_image,
                                            'size' => 'md'
                                        ])
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $lang->name }}</div>
                                    <div class="small text-muted">Flag Code: <code>{{ strtoupper($lang->flag_code) }}</code></div>
                                </td>
                                <td>
                                    <span class="badge bg-dark text-white px-2 py-1">{{ strtoupper($lang->code) }}</span>
                                </td>
                                <td class="text-muted small">{{ $lang->native_name ?: '-' }}</td>
                                <td>
                                    @if($lang->is_default)
                                        <span class="badge bg-warning text-dark fw-semibold">
                                            <i class="bi bi-star-fill me-1"></i> Default
                                        </span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>{{ $lang->sort_order }}</td>
                                <td>
                                    @if($lang->is_active)
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.languages.edit', $lang->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Language">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        @if(!$lang->is_default)
                                            <form action="{{ route('admin.languages.destroy', $lang->id) }}" method="POST" onsubmit="return confirm('Delete language {{ $lang->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    No languages configured yet. Click "Add New Language" to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($languages->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $languages->links() }}
            </div>
        @endif
    </div>
@endsection
