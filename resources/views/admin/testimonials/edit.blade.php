@extends('admin.layouts.app')

@section('title', 'Edit Client Testimonial')
@section('page_title', 'Edit Testimonial: ' . $testimonial->client_name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.testimonials.index') }}" class="text-success text-decoration-none">Testimonials</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-chat-quote text-success me-2"></i> Edit Client Quote & Translations</h5>
            
            <button type="button" class="btn btn-auto-translate btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-translate"></i>
                <span>Auto-Translate (Google API)</span>
            </button>
        </div>

        <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="card-body p-4">
                
                <!-- Client Metadata -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Client Name <span class="text-danger">*</span></label>
                        <input type="text" name="client_name" class="form-control" required value="{{ old('client_name', $testimonial->client_name) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Company / Organization</label>
                        <input type="text" name="client_company" class="form-control" value="{{ old('client_company', $testimonial->client_company) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Avatar Photo URL</label>
                        <input type="text" name="client_avatar" class="form-control" value="{{ old('client_avatar', $testimonial->client_avatar) }}">
                    </div>
                </div>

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
                                    <label class="form-label fw-semibold">Client Role / Position ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                                    <input type="text" name="client_position[{{ $locale }}]" class="form-control" {{ $locale === 'en' ? 'required' : '' }} value="{{ old('client_position.' . $locale, $testimonial->client_position[$locale] ?? '') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Testimonial Quote ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                                    <textarea name="content[{{ $locale }}]" class="form-control" rows="4" {{ $locale === 'en' ? 'required' : '' }}>{{ old('content.' . $locale, $testimonial->content[$locale] ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Attributes -->
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-star text-warning me-2"></i> Rating & Publication</h5>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Rating Score (1 to 5 Stars)</label>
                        <select name="rating" class="form-select">
                            <option value="5" {{ old('rating', $testimonial->rating) == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ 5 Stars (Exceptional)</option>
                            <option value="4" {{ old('rating', $testimonial->rating) == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ 4 Stars (Very Good)</option>
                            <option value="3" {{ old('rating', $testimonial->rating) == 3 ? 'selected' : '' }}>⭐⭐⭐ 3 Stars (Good)</option>
                            <option value="2" {{ old('rating', $testimonial->rating) == 2 ? 'selected' : '' }}>⭐⭐ 2 Stars (Fair)</option>
                            <option value="1" {{ old('rating', $testimonial->rating) == 1 ? 'selected' : '' }}>⭐ 1 Star (Poor)</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Display Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $testimonial->sort_order) }}">
                    </div>

                    <div class="col-md-4 d-flex align-items-center pt-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $testimonial->is_active ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">Publish on Frontend</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between">
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success fw-bold px-4">
                    <i class="bi bi-check-lg me-1"></i> Update Testimonial
                </button>
            </div>
        </form>
    </div>
@endsection
