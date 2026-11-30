@extends('admin.layouts.app')

@section('title', 'Blog Categories')
@section('page_title', 'Blog & Article Categories')

@section('breadcrumb')
    <li class="breadcrumb-item active">Blog Categories</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-tags text-success me-2"></i> Category Catalog</h5>
            <a href="{{ route('admin.blog-categories.create') }}" class="btn btn-success btn-sm fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Add New Category
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Category Name & Translations</th>
                            <th>Slug</th>
                            <th>Articles Count</th>
                            <th>Sort Order</th>
                            <th>Status</th>
                            <th class="text-end" style="width: 130px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $category->trans('name') }}</div>
                                    <div class="small text-muted">
                                        🇬🇧 {{ $category->getTranslation('name', 'en') }} 
                                        @if($category->getTranslation('name', 'id')) | 🇮🇩 {{ $category->getTranslation('name', 'id') }} @endif
                                    </div>
                                </td>
                                <td><code>{{ $category->slug }}</code></td>
                                <td>
                                    <span class="badge bg-light text-primary border border-primary-subtle px-2 py-1">
                                        <i class="bi bi-journal-text me-1"></i> {{ $category->articles()->count() }} Articles
                                    </span>
                                </td>
                                <td>{{ $category->sort_order }}</td>
                                <td>
                                    @if($category->is_active)
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.blog-categories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Category">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.blog-categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete this blog category?');">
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
                                    No blog categories found. Click "Add New Category" to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($categories->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
