@extends('admin.layouts.app')

@section('title', 'Legal Articles')
@section('page_title', 'Legal Updates & Regulatory Insights')

@section('breadcrumb')
    <li class="breadcrumb-item active">Articles</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-journal-text text-success me-2"></i> Published Articles & Insights</h5>
                <span class="text-muted small">Manage statutory commentary, investment briefs, and author bylines.</span>
            </div>
            <a href="{{ route('admin.articles.create') }}" class="btn btn-success d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>Publish Article</span>
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 110px;">Thumbnail</th>
                            <th>Article Title & Category</th>
                            <th>Author</th>
                            <th>Views</th>
                            <th>Published Date</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($articles as $art)
                            <tr>
                                <td>
                                    <div class="rounded-2 overflow-hidden border shadow-sm" style="width: 90px; height: 55px;">
                                        <img src="{{ $art->featured_image ?? 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=300&auto=format&fit=crop' }}" alt="Thumb" class="w-100 h-100" style="object-fit: cover;">
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $art->trans('title') }}</div>
                                    <span class="badge bg-light text-success border border-success-subtle small">{{ $art->blogCategory?->trans('name') ?? $art->trans('category') ?? 'Legal Brief' }}</span>
                                    <div class="small text-muted mt-1">Slug: <code>{{ $art->slug }}</code></div>
                                </td>
                                <td class="small fw-semibold text-secondary">
                                    {{ $art->author_name }}
                                </td>
                                <td class="small">
                                    <i class="bi bi-eye text-muted me-1"></i> {{ $art->views_count }}
                                </td>
                                <td class="small text-muted">
                                    {{ $art->published_at ? $art->published_at->format('M d, Y') : '-' }}
                                </td>
                                <td>
                                    @if($art->is_published)
                                        <span class="badge bg-success-subtle text-success">Published</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('public.article', $art->slug) }}" target="_blank" class="btn btn-sm btn-outline-info" title="View Public Post">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.articles.edit', $art->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.articles.destroy', $art->id) }}" method="POST" onsubmit="return confirm('Delete this article?');" class="d-inline">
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
                                <td colspan="7" class="text-center py-5 text-muted">No legal articles created yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($articles->hasPages())
            <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
@endsection
