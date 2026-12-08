@extends('admin.layouts.app')

@section('title', 'Edit Language')
@section('page_title', 'Edit Language: ' . $language->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.languages.index') }}" class="text-success text-decoration-none">Languages & Flags</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-translate text-success me-2"></i> Edit Language & Flag</h5>
            <div class="d-inline-flex align-items-center gap-2 bg-light border rounded px-2 py-1">
                @include('public.partials.flag-icon', [
                    'flagCode' => $language->flag_code,
                    'flagImage' => $language->flag_image,
                    'size' => 'md'
                ])
                <span class="small fw-bold">{{ $language->name }} ({{ strtoupper($language->code) }})</span>
            </div>
        </div>

        <form action="{{ route('admin.languages.update', $language->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Locale Code <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" required maxlength="10" value="{{ old('code', $language->code) }}">
                        <small class="text-muted">Short ISO code used in URLs & Google Translate API.</small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Language Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required value="{{ old('name', $language->name) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Region / Subtitle</label>
                        <input type="text" name="native_name" class="form-control" value="{{ old('native_name', $language->native_name) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Country Flag (Built-in SVG) <span class="text-danger">*</span></label>
                        <select name="flag_code" class="form-select" required>
                            @foreach($availableFlags as $fCode => $fLabel)
                                <option value="{{ $fCode }}" {{ old('flag_code', $language->flag_code) === $fCode ? 'selected' : '' }}>
                                    {{ $fLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Custom Flag Image URL (Optional)</label>
                        <input type="url" name="flag_image" class="form-control" placeholder="https://... (overrides built-in SVG if provided)" value="{{ old('flag_image', $language->flag_image) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Display Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $language->sort_order) }}">
                    </div>

                    <div class="col-md-4 d-flex align-items-center pt-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $language->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">Active in Flag Dropdown</label>
                        </div>
                    </div>

                    <div class="col-md-4 d-flex align-items-center pt-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_default" id="is_default" value="1" {{ old('is_default', $language->is_default) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_default">Set as Default Language</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between">
                <a href="{{ route('admin.languages.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success fw-bold px-4">
                    <i class="bi bi-check-lg me-1"></i> Update Language
                </button>
            </div>
        </form>
    </div>
@endsection
