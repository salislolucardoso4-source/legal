@extends('admin.layouts.app')

@section('title', 'Edit Hero Slide')
@section('page_title', 'Edit Hero Slide #' . $slider->id)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.sliders.index') }}" class="text-success text-decoration-none">Hero Sliders</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-pencil-square text-success me-2"></i> Edit Slide Layers & Media</h5>
            
            <!-- Auto-Translate Button -->
            <button type="button" class="btn btn-auto-translate btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-translate"></i>
                <span>Auto-Translate (Google API)</span>
            </button>
        </div>

        <form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST">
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
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Badge Text ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="badge_text[{{ $locale }}]" class="form-control" value="{{ old('badge_text.' . $locale, $slider->badge_text[$locale] ?? '') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">CTA Button Text ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="cta_button_text[{{ $locale }}]" class="form-control" value="{{ old('cta_button_text.' . $locale, $slider->cta_button_text[$locale] ?? '') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Main Title (Headline) ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                                    <input type="text" name="title[{{ $locale }}]" class="form-control" {{ $locale === 'en' ? 'required' : '' }} value="{{ old('title.' . $locale, $slider->title[$locale] ?? '') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Subtitle ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="subtitle[{{ $locale }}]" class="form-control" value="{{ old('subtitle.' . $locale, $slider->subtitle[$locale] ?? '') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Description Paragraph ({{ strtoupper($locale) }})</label>
                                    <textarea name="description[{{ $locale }}]" class="form-control" rows="3">{{ old('description.' . $locale, $slider->description[$locale] ?? '') }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Secondary Button Text ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="secondary_button_text[{{ $locale }}]" class="form-control" value="{{ old('secondary_button_text.' . $locale, $slider->secondary_button_text[$locale] ?? '') }}">
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>

                <!-- Appearance & Animation Layers -->
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-sliders text-success me-2"></i> Appearance & Animation Layers</h5>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Background Image URL <span class="text-danger">*</span></label>
                        <input type="text" name="bg_image" class="form-control" required value="{{ old('bg_image', $slider->bg_image) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Display Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" required value="{{ old('sort_order', $slider->sort_order) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">CTA Button Target URL</label>
                        <input type="text" name="cta_button_url" class="form-control" value="{{ old('cta_button_url', $slider->cta_button_url) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Secondary Button Target URL</label>
                        <input type="text" name="secondary_button_url" class="form-control" value="{{ old('secondary_button_url', $slider->secondary_button_url) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Layer Horizontal Alignment</label>
                        <select name="layer_alignment" class="form-select">
                            <option value="left" {{ $slider->layer_alignment === 'left' ? 'selected' : '' }}>Left Aligned</option>
                            <option value="center" {{ $slider->layer_alignment === 'center' ? 'selected' : '' }}>Center Aligned</option>
                            <option value="right" {{ $slider->layer_alignment === 'right' ? 'selected' : '' }}>Right Aligned</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Layer Entry Animation Style</label>
                        <select name="layer_animation" class="form-select">
                            <option value="fade-up" {{ $slider->layer_animation === 'fade-up' ? 'selected' : '' }}>Fade Up (Smooth Elevation)</option>
                            <option value="slide-left" {{ $slider->layer_animation === 'slide-left' ? 'selected' : '' }}>Slide from Left (Dynamic Sweep)</option>
                            <option value="zoom-in" {{ $slider->layer_animation === 'zoom-in' ? 'selected' : '' }}>Zoom In (Focus Impact)</option>
                        </select>
                    </div>

                    <div class="col-md-4 d-flex align-items-center pt-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $slider->is_active ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">Publish & Activate Slide</label>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between">
                <a href="{{ route('admin.sliders.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success fw-bold px-4">
                    <i class="bi bi-check-lg me-1"></i> Update Hero Slide
                </button>
            </div>
        </form>
    </div>
@endsection
