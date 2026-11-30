@extends('admin.layouts.app')

@section('title', 'Edit Practice Area')
@section('page_title', 'Edit Practice Area: ' . $practiceArea->trans('title'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.practice-areas.index') }}" class="text-success text-decoration-none">Practice Areas</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-pencil-square text-success me-2"></i> Edit Practice Area Details</h5>
            
            <button type="button" class="btn btn-auto-translate btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-translate"></i>
                <span>Auto-Translate (Google API)</span>
            </button>
        </div>

        <form action="{{ route('admin.practice-areas.update', $practiceArea->id) }}" method="POST">
            @csrf
            @method('PUT')
            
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
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Service Name ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                                    <input type="text" name="title[{{ $locale }}]" class="form-control" {{ $locale === 'en' ? 'required' : '' }} value="{{ old('title.' . $locale, $practiceArea->title[$locale] ?? '') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Category Badge ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="category[{{ $locale }}]" class="form-control" value="{{ old('category.' . $locale, $practiceArea->category[$locale] ?? '') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Executive Excerpt / Summary ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                                    <textarea name="excerpt[{{ $locale }}]" class="form-control" rows="2" {{ $locale === 'en' ? 'required' : '' }}>{{ old('excerpt.' . $locale, $practiceArea->excerpt[$locale] ?? '') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Detailed Service Description (HTML) ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                                    <textarea name="content[{{ $locale }}]" class="form-control font-monospace" rows="8" {{ $locale === 'en' ? 'required' : '' }}>{{ old('content.' . $locale, $practiceArea->content[$locale] ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Attributes & Settings -->
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-gear text-success me-2"></i> Service Configuration & Visuals</h5>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">URL Slug</label>
                        <input type="text" name="slug" class="form-control" required value="{{ old('slug', $practiceArea->slug) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Bootstrap Icon Class <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-tag"></i></span>
                            <input type="text" name="icon" class="form-control" required value="{{ old('icon', $practiceArea->icon) }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Display Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" required value="{{ old('sort_order', $practiceArea->sort_order) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Featured Image URL</label>
                        <input type="text" name="featured_image" class="form-control" value="{{ old('featured_image', $practiceArea->featured_image) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Key Capabilities (Features list)</label>
                        @php
                            $features = is_array($practiceArea->key_features) ? $practiceArea->key_features : [];
                        @endphp
                        <div class="row g-2">
                            <div class="col-6"><input type="text" name="key_features[]" class="form-control form-control-sm" placeholder="Capability 1" value="{{ $features[0] ?? '' }}"></div>
                            <div class="col-6"><input type="text" name="key_features[]" class="form-control form-control-sm" placeholder="Capability 2" value="{{ $features[1] ?? '' }}"></div>
                            <div class="col-6"><input type="text" name="key_features[]" class="form-control form-control-sm" placeholder="Capability 3" value="{{ $features[2] ?? '' }}"></div>
                            <div class="col-6"><input type="text" name="key_features[]" class="form-control form-control-sm" placeholder="Capability 4" value="{{ $features[3] ?? '' }}"></div>
                        </div>
                    </div>

                    <div class="col-md-6 d-flex align-items-center pt-3">
                        <div class="form-check form-switch me-4">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ $practiceArea->is_featured ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_featured">Show on Homepage Highlights</label>
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $practiceArea->is_active ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">Active & Published</label>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between">
                <a href="{{ route('admin.practice-areas.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success fw-bold px-4">
                    <i class="bi bi-check-lg me-1"></i> Update Practice Area
                </button>
            </div>
        </form>
    </div>
@endsection
