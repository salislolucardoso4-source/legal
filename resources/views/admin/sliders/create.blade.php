@extends('admin.layouts.app')

@section('title', 'Add Hero Slide')
@section('page_title', 'Create Revolution Hero Slide')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.sliders.index') }}" class="text-success text-decoration-none">Hero Sliders</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-layers text-success me-2"></i> Slide Configuration & Layer Content</h5>
            
            <!-- Auto-Translate Button -->
            <button type="button" class="btn btn-auto-translate btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-translate"></i>
                <span>Auto-Translate (Google API)</span>
            </button>
        </div>

        <form action="{{ route('admin.sliders.store') }}" method="POST">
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
                    
                    <!-- EN TAB -->
                    <div class="tab-pane fade show active" id="content-en" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Badge Text (EN)</label>
                                <input type="text" name="badge_text[en]" class="form-control" placeholder="e.g. Premier Law Firm in Timor-Leste" value="{{ old('badge_text.en') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">CTA Button Text (EN)</label>
                                <input type="text" name="cta_button_text[en]" class="form-control" placeholder="e.g. Schedule Consultation" value="{{ old('cta_button_text.en') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Main Title (Headline) (EN) <span class="text-danger">*</span></label>
                                <input type="text" name="title[en]" class="form-control" required placeholder="e.g. Strategic Clarity. Proactive Mitigation. Commercial Certainty." value="{{ old('title.en') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Subtitle (EN)</label>
                                <input type="text" name="subtitle[en]" class="form-control" placeholder="e.g. Integrated Corporate Legal Counsel for Companies & Startups" value="{{ old('subtitle.en') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description Paragraph (EN)</label>
                                <textarea name="description[en]" class="form-control" rows="3" placeholder="Detailed explanation shown in the revolution layer...">{{ old('description.en') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Secondary Button Text (EN)</label>
                                <input type="text" name="secondary_button_text[en]" class="form-control" placeholder="e.g. Explore Practice Areas" value="{{ old('secondary_button_text.en') }}">
                            </div>
                        </div>
                    </div>

                    <!-- ID TAB -->
                    <div class="tab-pane fade" id="content-id" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Badge Text (ID)</label>
                                <input type="text" name="badge_text[id]" class="form-control" placeholder="Teks badge..." value="{{ old('badge_text.id') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">CTA Button Text (ID)</label>
                                <input type="text" name="cta_button_text[id]" class="form-control" placeholder="Teks tombol CTA..." value="{{ old('cta_button_text.id') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Main Title (ID)</label>
                                <input type="text" name="title[id]" class="form-control" placeholder="Judul slide bahasa Indonesia..." value="{{ old('title.id') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Subtitle (ID)</label>
                                <input type="text" name="subtitle[id]" class="form-control" placeholder="Subjudul bahasa Indonesia..." value="{{ old('subtitle.id') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description Paragraph (ID)</label>
                                <textarea name="description[id]" class="form-control" rows="3" placeholder="Deskripsi bahasa Indonesia...">{{ old('description.id') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Secondary Button Text (ID)</label>
                                <input type="text" name="secondary_button_text[id]" class="form-control" placeholder="Teks tombol sekunder..." value="{{ old('secondary_button_text.id') }}">
                            </div>
                        </div>
                    </div>

                    <!-- PT TAB -->
                    <div class="tab-pane fade" id="content-pt" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Badge Text (PT)</label>
                                <input type="text" name="badge_text[pt]" class="form-control" placeholder="Texto da etiqueta..." value="{{ old('badge_text.pt') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">CTA Button Text (PT)</label>
                                <input type="text" name="cta_button_text[pt]" class="form-control" placeholder="Botão CTA..." value="{{ old('cta_button_text.pt') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Main Title (PT)</label>
                                <input type="text" name="title[pt]" class="form-control" placeholder="Título em português..." value="{{ old('title.pt') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Subtitle (PT)</label>
                                <input type="text" name="subtitle[pt]" class="form-control" placeholder="Subtítulo em português..." value="{{ old('subtitle.pt') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description Paragraph (PT)</label>
                                <textarea name="description[pt]" class="form-control" rows="3" placeholder="Descrição em português...">{{ old('description.pt') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Secondary Button Text (PT)</label>
                                <input type="text" name="secondary_button_text[pt]" class="form-control" placeholder="Botão secundário..." value="{{ old('secondary_button_text.pt') }}">
                            </div>
                        </div>
                    </div>

                    <!-- TET TAB -->
                    <div class="tab-pane fade" id="content-tet" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Badge Text (TET)</label>
                                <input type="text" name="badge_text[tet]" class="form-control" placeholder="Tekstu badge..." value="{{ old('badge_text.tet') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">CTA Button Text (TET)</label>
                                <input type="text" name="cta_button_text[tet]" class="form-control" placeholder="Botawn CTA..." value="{{ old('cta_button_text.tet') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Main Title (TET)</label>
                                <input type="text" name="title[tet]" class="form-control" placeholder="Títulu lia-tetun..." value="{{ old('title.tet') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Subtitle (TET)</label>
                                <input type="text" name="subtitle[tet]" class="form-control" placeholder="Subtítulu lia-tetun..." value="{{ old('subtitle.tet') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description Paragraph (TET)</label>
                                <textarea name="description[tet]" class="form-control" rows="3" placeholder="Deskrisaun lia-tetun...">{{ old('description.tet') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Secondary Button Text (TET)</label>
                                <input type="text" name="secondary_button_text[tet]" class="form-control" placeholder="Botawn sekundáriu..." value="{{ old('secondary_button_text.tet') }}">
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Slide Layer & Appearance Settings -->
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-sliders text-success me-2"></i> Appearance & Animation Layers</h5>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Background Image URL <span class="text-danger">*</span></label>
                        <input type="text" name="bg_image" class="form-control" required placeholder="https://images.unsplash.com/..." value="{{ old('bg_image', 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=1920&auto=format&fit=crop') }}">
                        <span class="text-muted small">High-resolution horizontal corporate or legal photography (1920x1080 recommended).</span>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Display Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" required value="{{ old('sort_order', 1) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">CTA Button Target URL</label>
                        <input type="text" name="cta_button_url" class="form-control" placeholder="e.g. #consultation or /page/corporate-retainer" value="{{ old('cta_button_url', '#consultation') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Secondary Button Target URL</label>
                        <input type="text" name="secondary_button_url" class="form-control" placeholder="e.g. #practice-areas or /practice-areas" value="{{ old('secondary_button_url', '#practice-areas') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Layer Horizontal Alignment</label>
                        <select name="layer_alignment" class="form-select">
                            <option value="left" selected>Left Aligned</option>
                            <option value="center">Center Aligned</option>
                            <option value="right">Right Aligned</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Layer Entry Animation Style</label>
                        <select name="layer_animation" class="form-select">
                            <option value="fade-up" selected>Fade Up (Smooth Elevation)</option>
                            <option value="slide-left">Slide from Left (Dynamic Sweep)</option>
                            <option value="zoom-in">Zoom In (Focus Impact)</option>
                        </select>
                    </div>

                    <div class="col-md-4 d-flex align-items-center pt-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                            <label class="form-check-label fw-semibold" for="is_active">Publish & Activate Slide</label>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between">
                <a href="{{ route('admin.sliders.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success fw-bold px-4">
                    <i class="bi bi-check-lg me-1"></i> Save Hero Slide
                </button>
            </div>
        </form>
    </div>
@endsection
