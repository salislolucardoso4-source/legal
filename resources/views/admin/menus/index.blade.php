@extends('admin.layouts.app')

@section('title', 'Menu Builder')
@section('page_title', 'Header & Footer Menu Builder')

@section('breadcrumb')
    <li class="breadcrumb-item active">Menu Builder</li>
@endsection

@section('content')
    <div class="row g-4">
        <!-- Quick Add Section (Add Page or Custom Link) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-file-earmark-plus text-success me-2"></i> Add Page to Menu</h5>
                </div>
                <div class="card-body p-3">
                    <p class="text-muted small mb-3">Select any published dynamic page to instantly append it to your site navigation:</p>
                    <ul class="list-group list-group-flush border rounded-3 mb-0" style="max-height: 280px; overflow-y: auto;">
                        @forelse($pages as $p)
                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                                <div>
                                    <div class="fw-semibold text-dark small">{{ $p->trans('title') }}</div>
                                    <span class="text-muted" style="font-size: 0.75rem;">/page/{{ $p->slug }}</span>
                                </div>
                                <form action="{{ route('admin.pages.add-to-menu', $p->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="location" value="header">
                                    <button type="submit" class="btn btn-sm btn-outline-success py-1 px-2" style="font-size: 0.75rem;">
                                        <i class="bi bi-plus-lg"></i> Add
                                    </button>
                                </form>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted small py-3">No pages available.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <!-- New Custom Menu Link -->
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-link-45deg text-success me-2"></i> Create Custom Menu Item</h5>
                </div>
                <div class="card-body p-3 text-center">
                    <p class="text-muted small mb-3">Add anchor links (e.g. <code>#practice-areas</code>), external links, or parent dropdown titles.</p>
                    <a href="{{ route('admin.menus.create') }}" class="btn btn-success w-100 fw-bold">
                        <i class="bi bi-plus-circle me-1"></i> Add Custom Menu Item
                    </a>
                </div>
            </div>
        </div>

        <!-- Menu Trees (Header & Footer) -->
        <div class="col-lg-8">
            <!-- Header Menus Card -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="bi bi-window-sidebar text-success me-2"></i> Main Header Navigation Structure
                    </h5>
                    <span class="badge bg-success-subtle text-success">Header Location</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 70px;">Order</th>
                                    <th>Menu Label (Multi-Language)</th>
                                    <th>Target URL / Link</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($headerMenus as $hmenu)
                                    <tr class="table-group-divider">
                                        <td class="fw-bold text-center">{{ $hmenu->sort_order }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">
                                                <i class="bi bi-list me-1 text-muted"></i> {{ $hmenu->trans('title') }}
                                            </div>
                                            <div class="text-muted small" style="font-size: 0.75rem;">
                                                ID: {{ $hmenu->title['id'] ?? '-' }} &bull; PT: {{ $hmenu->title['pt'] ?? '-' }} &bull; TET: {{ $hmenu->title['tet'] ?? '-' }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border font-monospace small">{{ $hmenu->url }}</span>
                                        </td>
                                        <td>
                                            @if($hmenu->is_active)
                                                <span class="badge bg-success-subtle text-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.menus.edit', $hmenu->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.menus.destroy', $hmenu->id) }}" method="POST" onsubmit="return confirm('Delete this menu item and its sub-menus?');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Sub-menus / Children -->
                                    @if($hmenu->allChildren->count() > 0)
                                        @foreach($hmenu->allChildren as $child)
                                            <tr class="bg-light">
                                                <td class="text-center text-muted small">&rdquor; {{ $child->sort_order }}</td>
                                                <td class="ps-4">
                                                    <div class="fw-semibold text-secondary">
                                                        <i class="bi bi-arrow-return-right me-1 text-success"></i> {{ $child->trans('title') }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-white text-muted border font-monospace small">{{ $child->url }}</span>
                                                </td>
                                                <td>
                                                    @if($child->is_active)
                                                        <span class="badge bg-success-subtle text-success small">Active</span>
                                                    @else
                                                        <span class="badge bg-secondary-subtle text-secondary small">Inactive</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('admin.menus.edit', $child->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('admin.menus.destroy', $child->id) }}" method="POST" onsubmit="return confirm('Delete this sub-menu?');" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif

                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No header menu items found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Footer Menus Card -->
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="bi bi-layout-text-window-reverse text-success me-2"></i> Footer Navigation Links
                    </h5>
                    <span class="badge bg-secondary-subtle text-dark">Footer Location</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 70px;">Order</th>
                                    <th>Menu Label</th>
                                    <th>Target URL</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($footerMenus as $fmenu)
                                    <tr>
                                        <td class="fw-bold text-center">{{ $fmenu->sort_order }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $fmenu->trans('title') }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border font-monospace small">{{ $fmenu->url }}</span>
                                        </td>
                                        <td>
                                            @if($fmenu->is_active)
                                                <span class="badge bg-success-subtle text-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.menus.edit', $fmenu->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.menus.destroy', $fmenu->id) }}" method="POST" onsubmit="return confirm('Delete this footer menu?');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No footer menu items found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
