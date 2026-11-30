@extends('admin.layouts.app')

@section('title', 'Add Menu Item')
@section('page_title', 'Create Navigation Menu Item')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.menus.index') }}" class="text-success text-decoration-none">Menus</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-link text-success me-2"></i> Menu Item Configuration</h5>
            
            <button type="button" class="btn btn-auto-translate btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-translate"></i>
                <span>Auto-Translate (Google API)</span>
            </button>
        </div>

        <form action="{{ route('admin.menus.store') }}" method="POST">
            @csrf
            
            <div class="card-body p-4">
                
                <!-- Multi-Language Labels -->
                <ul class="nav nav-tabs nav-tabs-glo mb-4" id="langTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-en" data-bs-toggle="tab" data-bs-target="#content-en" type="button" role="tab">
                            🇬🇧 English Label (Source)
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

                <div class="tab-content border p-4 rounded-3 mb-4 bg-light-subtle" id="langTabsContent">
                    @foreach(['en', 'id', 'pt', 'tet'] as $locale)
                        <div class="tab-pane fade {{ $locale === 'en' ? 'show active' : '' }}" id="content-{{ $locale }}" role="tabpanel">
                            <label class="form-label fw-semibold">Menu Title / Label ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                            <input type="text" name="title[{{ $locale }}]" class="form-control" {{ $locale === 'en' ? 'required' : '' }} placeholder="e.g. Services, About Us, Consultation" value="{{ old('title.' . $locale) }}">
                        </div>
                    @endforeach
                </div>

                <!-- Destination & Placement Settings -->
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-compass text-success me-2"></i> Destination & Hierarchy</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Menu Type</label>
                        <select name="type" id="menu-type-select" class="form-select" onchange="toggleMenuType(this.value)">
                            <option value="custom" selected>Custom Link / Anchor</option>
                            <option value="page">Link to Dynamic Page</option>
                        </select>
                    </div>

                    <div class="col-md-6" id="field-page" style="display: none;">
                        <label class="form-label fw-semibold">Select Dynamic Page <span class="text-danger">*</span></label>
                        <select name="page_id" class="form-select">
                            <option value="">-- Choose Page --</option>
                            @foreach($pages as $pg)
                                <option value="{{ $pg->id }}" {{ old('page_id') == $pg->id ? 'selected' : '' }}>{{ $pg->trans('title') }} (/page/{{ $pg->slug }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6" id="field-custom-url">
                        <label class="form-label fw-semibold">Custom URL / Anchor <span class="text-danger">*</span></label>
                        <input type="text" name="custom_url" class="form-control" placeholder="e.g. #practice-areas or /practice-areas or https://..." value="{{ old('custom_url') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Parent Menu (for Sub-Menus / Dropdown)</label>
                        <select name="parent_id" class="form-select">
                            <option value="">-- None (Top Level Menu) --</option>
                            @foreach($parentCandidates as $pc)
                                <option value="{{ $pc->id }}" {{ old('parent_id') == $pc->id ? 'selected' : '' }}>{{ $pc->trans('title') }} ({{ ucfirst($pc->location) }})</option>
                            @endforeach
                        </select>
                        <span class="text-muted small">Select a parent to nest as a dropdown item.</span>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Menu Location</label>
                        <select name="location" class="form-select">
                            <option value="header" selected>Header Sticky Navbar</option>
                            <option value="footer">Footer Navigation Columns</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Link Target</label>
                        <select name="target" class="form-select">
                            <option value="_self" selected>Same Window (_self)</option>
                            <option value="_blank">New Tab (_blank)</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Sort Order Position</label>
                        <input type="number" name="sort_order" class="form-control" required value="{{ old('sort_order', 10) }}">
                    </div>

                    <div class="col-md-4 d-flex align-items-center pt-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                            <label class="form-check-label fw-semibold" for="is_active">Active & Visible in Navbar</label>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between">
                <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success fw-bold px-4">
                    <i class="bi bi-check-lg me-1"></i> Save Menu Item
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    function toggleMenuType(val) {
        if (val === 'page') {
            document.getElementById('field-page').style.display = 'block';
            document.getElementById('field-custom-url').style.display = 'none';
        } else {
            document.getElementById('field-page').style.display = 'none';
            document.getElementById('field-custom-url').style.display = 'block';
        }
    }
</script>
@endsection
