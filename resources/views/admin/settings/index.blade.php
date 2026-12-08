@extends('admin.layouts.app')

@section('title', 'General Settings & API')
@section('page_title', 'Firm Identity & Translation Settings')

@section('breadcrumb')
    <li class="breadcrumb-item active">Settings</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-sliders text-success me-2"></i> Genny Legal Office Configuration</h5>
            
            <button type="button" class="btn btn-auto-translate btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-translate"></i>
                <span>Auto-Translate (Google API)</span>
            </button>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="card-body p-4">
                
                <!-- 1. Google Translation API Settings -->
                <div class="p-4 rounded-4 mb-4 bg-light-subtle border border-success-subtle">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 bg-success text-white rounded">
                                <i class="bi bi-translate fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark">Google Cloud Translation API Configuration</h5>
                                <span class="text-muted small">Powering automated multi-lingual content syncing for English, Indonesian, Portuguese, and Tetum.</span>
                            </div>
                        </div>
                        <span class="badge bg-success-subtle text-success px-3 py-2 fw-semibold">
                            v2 REST API
                        </span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Google Cloud Translation API Key</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-key-fill text-warning"></i></span>
                                <input type="text" name="google_translate_api_key[value]" class="form-control font-monospace" placeholder="AIzaSy..." value="{{ old('google_translate_api_key.value', setting('google_translate_api_key', '')) }}">
                            </div>
                            <span class="text-muted small">Configurable in <code>.env</code> as <code>GOOGLE_TRANSLATE_API_KEY</code> or saved dynamically here. When blank, the system automatically uses the intelligent internal dictionary fallback without failing.</span>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Auto-Sync On Save</label>
                            <select name="google_translate_auto_sync[value]" class="form-select">
                                <option value="1" {{ setting('google_translate_auto_sync', '1') == '1' ? 'selected' : '' }}>Enabled (Recommended)</option>
                                <option value="0" {{ setting('google_translate_auto_sync', '1') == '0' ? 'selected' : '' }}>Disabled (Manual only)</option>
                            </select>
                            <span class="text-muted small">Enable automatic background translation suggestions.</span>
                        </div>
                    </div>
                </div>

                <!-- 2. Multi-Language Firm Identity -->
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-building text-success me-2"></i> Firm Identity & Tagline (4 Languages)</h5>

                <ul class="nav nav-tabs nav-tabs-glo mb-4" id="langTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-en" data-bs-toggle="tab" data-bs-target="#content-en" type="button" role="tab">
                            🇬🇧 English (Default)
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
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Firm Name ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="site_name[{{ $locale }}]" class="form-control" value="{{ old('site_name.' . $locale, $settings['site_name']->value[$locale] ?? 'Genny Legal Office') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Navbar Subtitle / Short Tagline ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="navbar_tagline[{{ $locale }}]" class="form-control" value="{{ old('navbar_tagline.' . $locale, $settings['navbar_tagline']->value[$locale] ?? 'ADVOCATES & LEGAL CONSULTANTS') }}" placeholder="e.g. ADVOCATES & LEGAL CONSULTANTS">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Office Operating Hours ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="office_hours[{{ $locale }}]" class="form-control" value="{{ old('office_hours.' . $locale, $settings['office_hours']->value[$locale] ?? 'Monday - Friday: 08:30 - 17:30 (TLT)') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Office Address ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="address[{{ $locale }}]" class="form-control" value="{{ old('address.' . $locale, $settings['address']->value[$locale] ?? 'Rua de Nu Laran, Bairo Pite, Dili, Timor-Leste') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Firm Tagline / Footer Mission ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="site_tagline[{{ $locale }}]" class="form-control" value="{{ old('site_tagline.' . $locale, $settings['site_tagline']->value[$locale] ?? 'Statutory Certainty, Proactive Risk Mitigation, and Commercial Dispute Advocacy') }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- 2.5 Website Logo Configuration -->
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-image text-success me-2"></i> Website Logo Configuration</h5>

                @php
                    $currentLogo = setting('site_logo', '');
                    $logoUrl = $currentLogo ? (str_starts_with($currentLogo, 'http') ? $currentLogo : asset($currentLogo)) : '';
                @endphp

                <div class="row g-3 align-items-center mb-4 p-3 rounded-3 bg-light-subtle border">
                    <div class="col-md-2 text-center">
                        @if($logoUrl)
                            <div class="p-2 bg-white border rounded-3 d-inline-flex align-items-center justify-content-center" style="min-width: 72px; min-height: 72px;">
                                <img src="{{ $logoUrl }}" alt="Website Logo" style="max-height: 56px; max-width: 120px; object-fit: contain;">
                            </div>
                        @else
                            <div class="d-inline-flex align-items-center justify-content-center bg-success text-white rounded-circle" style="width: 56px; height: 56px; background: linear-gradient(135deg, #14532D, #15803D) !important; border: 2px solid #C5A059;">
                                <i class="fa-solid fa-scale-balanced fs-4 text-warning"></i>
                            </div>
                            <div class="small text-muted mt-1" style="font-size: 0.7rem;">Default Emblem</div>
                        @endif
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Upload Website Logo (PNG, JPG, WEBP, SVG)</label>
                        <input type="file" name="site_logo_file" class="form-control" accept=".png,.jpg,.jpeg,.webp,.svg">
                        <span class="text-muted small">Recommended transparent PNG/SVG (max 3MB).</span>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Or Logo Image URL</label>
                        <input type="text" name="site_logo[value]" class="form-control" value="{{ old('site_logo.value', $currentLogo) }}" placeholder="https://... or uploads/settings/logo.png">
                        @if($currentLogo)
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="remove_site_logo" id="remove_site_logo" value="1">
                                <label class="form-check-label small text-danger fw-semibold" for="remove_site_logo">Remove custom logo (revert to default emblem)</label>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- 2.6 Website Favicon Configuration -->
                @php
                    $currentFavicon = setting('site_favicon', '');
                    $faviconUrl = $currentFavicon ? (str_starts_with($currentFavicon, 'http') ? $currentFavicon : asset($currentFavicon)) : '';
                @endphp

                <div class="row g-3 align-items-center mb-4 p-3 rounded-3 bg-light-subtle border">
                    <div class="col-md-2 text-center">
                        @if($faviconUrl)
                            <div class="p-2 bg-white border rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                <img src="{{ $faviconUrl }}" alt="Favicon Preview" style="width: 32px; height: 32px; object-fit: contain;">
                            </div>
                            <div class="small text-muted mt-1" style="font-size: 0.7rem;">Active Favicon</div>
                        @else
                            <div class="p-2 bg-white border rounded-3 d-inline-flex align-items-center justify-content-center text-muted" style="width: 56px; height: 56px;">
                                <i class="bi bi-globe2 fs-4"></i>
                            </div>
                            <div class="small text-muted mt-1" style="font-size: 0.7rem;">Default Favicon</div>
                        @endif
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold"><i class="bi bi-window-desktop text-success me-1"></i> Upload Browser Favicon (ICO, PNG, SVG)</label>
                        <input type="file" name="site_favicon_file" class="form-control" accept=".ico,.png,.svg,.webp,.jpg,.jpeg">
                        <span class="text-muted small">Recommended square 32x32 or 64x64 PNG/ICO (max 1MB).</span>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Or Favicon Image URL</label>
                        <input type="text" name="site_favicon[value]" class="form-control" value="{{ old('site_favicon.value', $currentFavicon) }}" placeholder="uploads/settings/genny_logo_transparent.png">
                        @if($currentFavicon)
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="remove_site_favicon" id="remove_site_favicon" value="1">
                                <label class="form-check-label small text-danger fw-semibold" for="remove_site_favicon">Remove custom favicon</label>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- 3. Direct Contact Channels & WhatsApp Configuration -->
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-telephone-outbound text-success me-2"></i> Direct Contact Channels & WhatsApp Configuration</h5>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Primary Contact Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-secondary"><i class="bi bi-envelope-fill"></i></span>
                            <input type="email" name="contact_email[value]" class="form-control" value="{{ old('contact_email.value', setting('contact_email', 'info@gennylegal.com')) }}" placeholder="info@gennylegal.com">
                        </div>
                        <span class="text-muted small">Receives notifications and displayed in header/footer.</span>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Direct Telephone Line</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-secondary"><i class="bi bi-telephone-fill"></i></span>
                            <input type="text" name="contact_phone[value]" class="form-control" value="{{ old('contact_phone.value', setting('contact_phone', '+67078743386')) }}" placeholder="+67078743386">
                        </div>
                        <span class="text-muted small">General office telephone for voice calls.</span>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-success d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-whatsapp me-1"></i> WhatsApp Business / Consultation Line</span>
                            @if(setting('contact_whatsapp'))
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('contact_whatsapp', '67078743386')) }}" target="_blank" class="badge text-bg-success text-decoration-none" title="Test WhatsApp Connection">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Test Chat
                                </a>
                            @endif
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-success text-white"><i class="bi bi-whatsapp"></i></span>
                            <input type="text" name="contact_whatsapp[value]" class="form-control fw-semibold" value="{{ old('contact_whatsapp.value', setting('contact_whatsapp', '+67078743386')) }}" placeholder="+67078743386">
                        </div>
                        <span class="text-success small fw-medium">
                            <i class="bi bi-check-circle-fill me-1"></i> Live-synced to Floating WhatsApp button, Top Bar, Consultation card, and Footer.
                        </span>
                    </div>
                </div>

                <!-- 4. Social Links & Google Maps Embed -->
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-share text-success me-2"></i> Social Media Links & Maps Embed</h5>
                <p class="text-muted small mb-3">
                    <i class="bi bi-info-circle text-success me-1"></i> <strong>Facebook, Instagram, and YouTube</strong> icons are displayed in the website <strong>Top Bar</strong> (right side before Admin Login) and Footer.
                </p>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold"><i class="fab fa-facebook-f text-primary me-1"></i> Facebook URL (Top Bar & Footer)</label>
                        <input type="text" name="social_facebook[value]" class="form-control" value="{{ old('social_facebook.value', setting('social_facebook', 'https://facebook.com/gennylegal')) }}" placeholder="https://facebook.com/gennylegal">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold"><i class="fab fa-instagram text-danger me-1"></i> Instagram URL (Top Bar & Footer)</label>
                        <input type="text" name="social_instagram[value]" class="form-control" value="{{ old('social_instagram.value', setting('social_instagram', 'https://instagram.com/gennylegal')) }}" placeholder="https://instagram.com/gennylegal">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold"><i class="fab fa-youtube text-danger me-1"></i> YouTube URL (Top Bar & Footer)</label>
                        <input type="text" name="social_youtube[value]" class="form-control" value="{{ old('social_youtube.value', setting('social_youtube', 'https://youtube.com/@gennylegal')) }}" placeholder="https://youtube.com/@gennylegal">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold"><i class="fab fa-linkedin-in text-info me-1"></i> LinkedIn Firm Page</label>
                        <input type="text" name="social_linkedin[value]" class="form-control" value="{{ old('social_linkedin.value', setting('social_linkedin', 'https://linkedin.com/company/gennylegal')) }}" placeholder="https://linkedin.com/company/gennylegal">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold"><i class="fab fa-x-twitter text-dark me-1"></i> Twitter / X Profile</label>
                        <input type="text" name="social_twitter[value]" class="form-control" value="{{ old('social_twitter.value', setting('social_twitter', 'https://twitter.com/gennylegal')) }}" placeholder="https://twitter.com/gennylegal">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Google Maps Embed URL</label>
                        <input type="text" name="google_maps_embed[value]" class="form-control" value="{{ old('google_maps_embed.value', setting('google_maps_embed', '')) }}">
                        <span class="text-muted small">Paste the iframe <code>src</code> attribute from Google Maps for Dili headquarters.</span>
                    </div>
                </div>

            </div>

            <div class="card-footer bg-white border-top py-3 d-flex justify-content-end">
                <button type="submit" class="btn btn-success fw-bold px-4">
                    <i class="bi bi-save me-1"></i> Save All Settings
                </button>
            </div>
        </form>
    </div>
@endsection
