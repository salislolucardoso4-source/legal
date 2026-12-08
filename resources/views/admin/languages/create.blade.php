@extends('admin.layouts.app')

@section('title', 'Add Language')
@section('page_title', 'Add New Language & Flag')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.languages.index') }}" class="text-success text-decoration-none">Languages & Flags</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-translate text-success me-2"></i> Language Configuration</h5>
        </div>

        <form action="{{ route('admin.languages.store') }}" method="POST">
            @csrf

            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Locale Code <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" required maxlength="10" placeholder="e.g. en, id, pt, tet, fr" value="{{ old('code') }}">
                        <small class="text-muted">Short ISO code used in URLs & Google Translate API.</small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Language Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Bahasa Indonesia" value="{{ old('name') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Region / Subtitle</label>
                        <input type="text" name="native_name" class="form-control" placeholder="e.g. Timor-Leste / Default" value="{{ old('native_name') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Country Flag (Built-in SVG) <span class="text-danger">*</span></label>
                        <select name="flag_code" class="form-select" required>
                            @foreach($availableFlags as $fCode => $fLabel)
                                <option value="{{ $fCode }}" {{ old('flag_code', 'gb') === $fCode ? 'selected' : '' }}>
                                    {{ $fLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Custom Flag Image URL (Optional)</label>
                        <input type="url" name="flag_image" class="form-control" placeholder="https://... (overrides built-in SVG if provided)" value="{{ old('flag_image') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Display Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', 0) }}">
                    </div>

                    <div class="col-md-4 d-flex align-items-center pt-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                            <label class="form-check-label fw-semibold" for="is_active">Active in Flag Dropdown</label>
                        </div>
                    </div>

                    <div class="col-md-4 d-flex align-items-center pt-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_default" id="is_default" value="1" {{ old('is_default') ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_default">Set as Default Language</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between">
                <a href="{{ route('admin.languages.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success fw-bold px-4">
                    <i class="bi bi-check-lg me-1"></i> Save Language
                </button>
            </div>
        </form>
    </div>
@endsection
