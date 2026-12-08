@extends('admin.layouts.app')

@section('title', 'Edit About Section')
@section('page_title', 'Edit About Genny Legal Section')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.about-sections.index') }}" class="text-success text-decoration-none">About Section</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-building-check text-success me-2"></i> Edit About Content & Translations</h5>
            <button type="button" class="btn btn-auto-translate btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-translate"></i>
                <span>Auto-Translate (Google API)</span>
            </button>
        </div>

        <form action="{{ route('admin.about-sections.update', $aboutSection->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body p-4">
                <!-- Multi-Language Tabs Header -->
                <ul class="nav nav-tabs nav-tabs-glo mb-4" id="langTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-en" data-bs-toggle="tab" data-bs-target="#content-en" type="button" role="tab">English (Default Source)</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-id" data-bs-toggle="tab" data-bs-target="#content-id" type="button" role="tab">Indonesian (ID)</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-pt" data-bs-toggle="tab" data-bs-target="#content-pt" type="button" role="tab">Portuguese (PT)</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-tet" data-bs-toggle="tab" data-bs-target="#content-tet" type="button" role="tab">Tetum (TET)</button>
                    </li>
                </ul>

                <!-- Multi-Language Tab Panes -->
                <div class="tab-content border p-4 rounded-3 mb-4 bg-light-subtle" id="langTabsContent">
                    @foreach(['en', 'id', 'pt', 'tet'] as $locale)
                        <div class="tab-pane fade {{ $locale === 'en' ? 'show active' : '' }}" id="content-{{ $locale }}" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Section Tag ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="section_tag[{{ $locale }}]" class="form-control" value="{{ old('section_tag.' . $locale, $aboutSection->section_tag[$locale] ?? '') }}">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Main Heading ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                                    <input type="text" name="title[{{ $locale }}]" class="form-control" {{ $locale === 'en' ? 'required' : '' }} value="{{ old('title.' . $locale, $aboutSection->title[$locale] ?? '') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Main Description (HTML allowed) ({{ strtoupper($locale) }})</label>
                                    <textarea name="description[{{ $locale }}]" class="form-control" rows="3">{{ old('description.' . $locale, $aboutSection->description[$locale] ?? '') }}</textarea>
                                </div>

                                <div class="col-md-5">
                                    <label class="form-label fw-semibold">Image Badge Title ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="badge_title[{{ $locale }}]" class="form-control" value="{{ old('badge_title.' . $locale, $aboutSection->badge_title[$locale] ?? '') }}">
                                </div>
                                <div class="col-md-7">
                                    <label class="form-label fw-semibold">Image Badge Subtitle ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="badge_subtitle[{{ $locale }}]" class="form-control" value="{{ old('badge_subtitle.' . $locale, $aboutSection->badge_subtitle[$locale] ?? '') }}">
                                </div>

                                <div class="col-12 pt-2">
                                    <h6 class="fw-bold text-success border-bottom pb-1 mb-2">4 Key Value Highlights ({{ strtoupper($locale) }})</h6>
                                </div>

                                @for($i = 1; $i <= 4; $i++)
                                    @php
                                        $tField = "feature_{$i}_title";
                                        $dField = "feature_{$i}_desc";
                                    @endphp
                                    <div class="col-md-6">
                                        <div class="p-3 bg-white border rounded-3">
                                            <label class="form-label fw-semibold small">Highlight {{ $i }} Title ({{ strtoupper($locale) }})</label>
                                            <input type="text" name="{{ $tField }}[{{ $locale }}]" class="form-control form-control-sm mb-2" value="{{ old("{$tField}.{$locale}", $aboutSection->{$tField}[$locale] ?? '') }}">
                                            <label class="form-label fw-semibold small">Highlight {{ $i }} Description ({{ strtoupper($locale) }})</label>
                                            <textarea name="{{ $dField }}[{{ $locale }}]" class="form-control form-control-sm" rows="2">{{ old("{$dField}.{$locale}", $aboutSection->{$dField}[$locale] ?? '') }}</textarea>
                                        </div>
                                    </div>
                                @endfor

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Primary Button Text ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="primary_btn_text[{{ $locale }}]" class="form-control" value="{{ old('primary_btn_text.' . $locale, $aboutSection->primary_btn_text[$locale] ?? '') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Secondary Button Text ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="secondary_btn_text[{{ $locale }}]" class="form-control" value="{{ old('secondary_btn_text.' . $locale, $aboutSection->secondary_btn_text[$locale] ?? '') }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Media, Links & Status -->
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-image text-success me-2"></i> Image, Button URLs & Display</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Image URL</label>
                        <input type="text" name="image_path" class="form-control" value="{{ old('image_path', $aboutSection->image_path) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Or Upload New Office Image (JPG/PNG/WEBP)</label>
                        <input type="file" name="image_file" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Primary Button URL</label>
                        <input type="text" name="primary_btn_url" class="form-control" value="{{ old('primary_btn_url', $aboutSection->primary_btn_url) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Secondary Button URL</label>
                        <input type="text" name="secondary_btn_url" class="form-control" value="{{ old('secondary_btn_url', $aboutSection->secondary_btn_url) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $aboutSection->sort_order) }}">
                    </div>
                    <div class="col-md-8 d-flex align-items-center pt-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $aboutSection->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">Active / Display on Homepage</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between">
                <a href="{{ route('admin.about-sections.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success fw-bold px-4">
                    <i class="bi bi-check-lg me-1"></i> Update About Section
                </button>
            </div>
        </form>
    </div>
@endsection
