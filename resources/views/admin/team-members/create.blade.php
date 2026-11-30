@extends('admin.layouts.app')

@section('title', 'Add Advocate')
@section('page_title', 'Create Advocate Profile')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.team-members.index') }}" class="text-success text-decoration-none">Team</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-person-plus text-success me-2"></i> Advocate Bio & Multi-Language Credentials</h5>
            
            <button type="button" class="btn btn-auto-translate btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-translate"></i>
                <span>Auto-Translate (Google API)</span>
            </button>
        </div>

        <form action="{{ route('admin.team-members.store') }}" method="POST">
            @csrf
            
            <div class="card-body p-4">
                
                <!-- Advocate Identity -->
                <div class="row g-3 mb-4">
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Prefix</label>
                        <input type="text" name="title_prefix" class="form-control" placeholder="Dr. / Adv." value="{{ old('title_prefix') }}">
                    </div>
                    <div class="col-md-7">
                        <label class="form-label fw-semibold">Full Legal Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Eugenia Brandao Dasilva" value="{{ old('name') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Suffix / Degrees</label>
                        <input type="text" name="title_suffix" class="form-control" placeholder="SH., M.Hum. / LL.M." value="{{ old('title_suffix') }}">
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
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Role / Title ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                                    <input type="text" name="role[{{ $locale }}]" class="form-control" {{ $locale === 'en' ? 'required' : '' }} placeholder="e.g. Managing Partner & Founder" value="{{ old('role.' . $locale) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Specialization Focus ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="specialization[{{ $locale }}]" class="form-control" placeholder="e.g. Corporate Law, FDI & Litigation" value="{{ old('specialization.' . $locale) }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Professional Biography ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                                    <textarea name="bio[{{ $locale }}]" class="form-control" rows="4" {{ $locale === 'en' ? 'required' : '' }} placeholder="Detailed background, legal bar admissions, education, and notable casework...">{{ old('bio.' . $locale) }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Contact & Social Details -->
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-person-lines-fill text-success me-2"></i> Contact & Photo Media</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Photo URL</label>
                        <input type="text" name="photo" class="form-control" placeholder="https://images.unsplash.com/..." value="{{ old('photo', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=800&auto=format&fit=crop') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="partner@gennylegal.com" value="{{ old('email') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Direct Phone / Mobile</label>
                        <input type="text" name="phone" class="form-control" placeholder="+670 77..." value="{{ old('phone') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">LinkedIn Profile URL</label>
                        <input type="text" name="linkedin_url" class="form-control" placeholder="https://linkedin.com/in/..." value="{{ old('linkedin_url') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" required value="{{ old('sort_order', 1) }}">
                    </div>

                    <div class="col-md-2 d-flex align-items-center pt-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                            <label class="form-check-label fw-semibold" for="is_active">Active</label>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between">
                <a href="{{ route('admin.team-members.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success fw-bold px-4">
                    <i class="bi bi-check-lg me-1"></i> Save Advocate Profile
                </button>
            </div>
        </form>
    </div>
@endsection
