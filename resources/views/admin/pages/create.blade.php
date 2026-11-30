@extends('admin.layouts.app')

@section('title', 'Create Page')
@section('page_title', 'Create Dynamic Page')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.pages.index') }}" class="text-success text-decoration-none">Pages</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-file-earmark-plus text-success me-2"></i> Page Content & Multi-Language Details</h5>
            
            <button type="button" class="btn btn-auto-translate btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-translate"></i>
                <span>Auto-Translate (Google API)</span>
            </button>
        </div>

        <form action="{{ route('admin.pages.store') }}" method="POST">
            @csrf
            
            <div class="card-body p-4">
                
                <!-- Multi-Language Tabs Header -->
                <ul class="nav nav-tabs nav-tabs-glo mb-4" id="langTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-en" data-bs-toggle="tab" data-bs-target="#content-en" type="button" role="tab">
                            🇬🇧 English (Default Source)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-id" data-bs-toggle="tab" data-bs-target="#content-id" type="button" role="tab">
                            🇮🇩 Indonesian (ID)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-pt" data-bs-toggle="tab" data-bs-target="#content-pt" type="button" role="tab">
                            🇵🇹 Portuguese (PT)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-tet" data-bs-toggle="tab" data-bs-target="#content-tet" type="button" role="tab">
                            🇹🇱 Tetum (TET)
                        </button>
                    </li>
                </ul>

                <!-- Multi-Language Tab Panes -->
                <div class="tab-content border p-4 rounded-3 mb-4 bg-light-subtle" id="langTabsContent">
                    @foreach(['en', 'id', 'pt', 'tet'] as $locale)
                        <div class="tab-pane fade {{ $locale === 'en' ? 'show active' : '' }}" id="content-{{ $locale }}" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Page Title ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                                    <input type="text" name="title[{{ $locale }}]" class="form-control" {{ $locale === 'en' ? 'required' : '' }} placeholder="e.g. About Genny Legal Office" value="{{ old('title.' . $locale) }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Brief Summary / Excerpt ({{ strtoupper($locale) }})</label>
                                    <textarea name="excerpt[{{ $locale }}]" class="form-control" rows="2" placeholder="Brief summary...">{{ old('excerpt.' . $locale) }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Rich HTML Content ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                                    <textarea name="content[{{ $locale }}]" class="form-control font-monospace" rows="10" {{ $locale === 'en' ? 'required' : '' }} placeholder="<h2>About GLO</h2><p>Full legal content, principles, and text...</p>">{{ old('content.' . $locale) }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">SEO Meta Title ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="meta_title[{{ $locale }}]" class="form-control" placeholder="Meta title for search engines..." value="{{ old('meta_title.' . $locale) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">SEO Meta Description ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="meta_description[{{ $locale }}]" class="form-control" placeholder="Meta description..." value="{{ old('meta_description.' . $locale) }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Page Attributes -->
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-gear text-success me-2"></i> Page Publishing Attributes</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">URL Slug (leave blank to auto-generate)</label>
                        <input type="text" name="slug" class="form-control" placeholder="e.g. about-us or foreign-investment-rules" value="{{ old('slug') }}">
                        <span class="text-muted small">Will be accessible at <code>/page/{slug}</code>.</span>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Banner Image URL</label>
                        <input type="text" name="banner_image" class="form-control" placeholder="https://images.unsplash.com/..." value="{{ old('banner_image') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Page Template Layout</label>
                        <select name="template" class="form-select">
                            <option value="default" selected>Default Full-Width Template</option>
                            <option value="with-sidebar">Page with Consultation Sidebar</option>
                            <option value="legal-compact">Legal Terms & Policy Format</option>
                        </select>
                    </div>

                    <div class="col-md-6 d-flex align-items-center pt-4">
                        <div class="form-check form-switch me-4">
                            <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" checked>
                            <label class="form-check-label fw-semibold" for="is_published">Publish Online</label>
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="add_to_header_menu" id="add_to_header_menu" value="1">
                            <label class="form-check-label fw-semibold" for="add_to_header_menu">Auto-Add to Header Menu</label>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between">
                <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success fw-bold px-4">
                    <i class="bi bi-check-lg me-1"></i> Save Dynamic Page
                </button>
            </div>
        </form>
    </div>
@endsection
