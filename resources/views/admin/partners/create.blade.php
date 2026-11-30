@extends('admin.layouts.app')

@section('title', 'Add Partner / Client')
@section('page_title', 'Create Partner / Institutional Client')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.partners.index') }}" class="text-success text-decoration-none">Partners</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-handshake text-success me-2"></i> Partner Information & Multi-Language Details</h5>
            
            <button type="button" class="btn btn-auto-translate btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-translate"></i>
                <span>Auto-Translate (Google API)</span>
            </button>
        </div>

        <form action="{{ route('admin.partners.store') }}" method="POST">
            @csrf
            
            <div class="card-body p-4">
                
                <!-- Partner Identity -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Partner / Entity Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. TradeInvest Timor-Leste" value="{{ old('name') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Logo Image URL</label>
                        <input type="text" name="logo_path" class="form-control" placeholder="https://..." value="{{ old('logo_path') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Official Website URL</label>
                        <input type="url" name="website_url" class="form-control" placeholder="https://example.com" value="{{ old('website_url') }}">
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
                                    <label class="form-label fw-semibold">Sector / Category ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="category[{{ $locale }}]" class="form-control" placeholder="e.g. Government Agency / Investment Promotion" value="{{ old('category.' . $locale) }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Description / Scope of Collaboration ({{ strtoupper($locale) }})</label>
                                    <textarea name="description[{{ $locale }}]" class="form-control" rows="3" placeholder="Brief note on strategic alliance or retained counsel status...">{{ old('description.' . $locale) }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Attributes -->
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-gear text-success me-2"></i> Display Order & Status</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Display Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}">
                    </div>

                    <div class="col-md-6 d-flex align-items-center pt-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                            <label class="form-check-label fw-semibold" for="is_active">Publish Logo on Frontend Showcase</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between">
                <a href="{{ route('admin.partners.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success fw-bold px-4">
                    <i class="bi bi-check-lg me-1"></i> Save Partner
                </button>
            </div>
        </form>
    </div>
@endsection
