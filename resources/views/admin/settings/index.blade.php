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

        <form action="{{ route('admin.settings.update') }}" method="POST">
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
                                    <label class="form-label fw-semibold">Office Operating Hours ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="office_hours[{{ $locale }}]" class="form-control" value="{{ old('office_hours.' . $locale, $settings['office_hours']->value[$locale] ?? 'Monday - Friday: 08:30 - 17:30 (TLT)') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Firm Tagline / Mission ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="site_tagline[{{ $locale }}]" class="form-control" value="{{ old('site_tagline.' . $locale, $settings['site_tagline']->value[$locale] ?? 'Statutory Certainty, Proactive Risk Mitigation, and Commercial Dispute Advocacy') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Office Address ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="address[{{ $locale }}]" class="form-control" value="{{ old('address.' . $locale, $settings['address']->value[$locale] ?? 'Rua de Nu Laran, Bairo Pite, Dili, Timor-Leste') }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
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
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-share text-success me-2"></i> Social Presence & Maps Embed</h5>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">LinkedIn Firm Page</label>
                        <input type="text" name="social_linkedin[value]" class="form-control" value="{{ old('social_linkedin.value', setting('social_linkedin', 'https://linkedin.com/company/gennylegal')) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Facebook Official Page</label>
                        <input type="text" name="social_facebook[value]" class="form-control" value="{{ old('social_facebook.value', setting('social_facebook', 'https://facebook.com/gennylegal')) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Twitter / X Profile</label>
                        <input type="text" name="social_twitter[value]" class="form-control" value="{{ old('social_twitter.value', setting('social_twitter', 'https://twitter.com/gennylegal')) }}">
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
