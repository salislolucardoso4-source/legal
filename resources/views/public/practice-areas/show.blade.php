@extends('public.layouts.app')

@section('title', $practiceArea->trans('title') . ' — Genny Legal Office')

@section('content')
    <!-- Practice Header Banner -->
    <div class="py-5" style="background: linear-gradient(135deg, #0b331b 0%, #14532D 100%); color: #ffffff;">
        <div class="container py-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('public.home') }}" class="text-white-50 text-decoration-none">{{ __('ui.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('public.practice-areas') }}" class="text-white-50 text-decoration-none">{{ __('ui.practice_areas') }}</a></li>
                    <li class="breadcrumb-item active text-warning" aria-current="page">{{ $practiceArea->trans('title') }}</li>
                </ol>
            </nav>
            <h1 class="text-white fw-bold mb-3" style="font-family: 'Cinzel', serif;">{{ $practiceArea->trans('title') }}</h1>
            <p class="text-white-50 lead mb-0" style="max-width: 780px;">{{ $practiceArea->trans('excerpt') }}</p>
        </div>
    </div>

    <!-- Practice Detail Body -->
    <section class="py-5 bg-white">
        <div class="container py-lg-4">
            <div class="row g-5">
                <div class="col-lg-8">
                    @if($practiceArea->featured_image)
                        <div class="mb-4 rounded-4 overflow-hidden shadow-sm" style="max-height: 400px;">
                            <img src="{{ $practiceArea->featured_image }}" alt="{{ $practiceArea->trans('title') }}" class="w-100 h-100" style="object-fit: cover;">
                        </div>
                    @endif

                    <div class="article-content" style="line-height: 1.9; font-size: 1.05rem; color: #334155;">
                        {!! $practiceArea->trans('content') !!}
                    </div>

                    @if(is_array($practiceArea->key_features) && count($practiceArea->key_features) > 0)
                        <div class="mt-5 p-4 rounded-4 bg-light border border-success-subtle">
                            <h4 class="fw-bold mb-3" style="font-family: 'Cinzel', serif; color: var(--primary-forest);">Key Institutional Capabilities:</h4>
                            <div class="row g-3">
                                @foreach($practiceArea->key_features as $feature)
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-shield-check text-success fs-5"></i>
                                            <span class="fw-semibold text-dark">{{ $feature }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Back and Consultation CTA -->
                    <div class="mt-5 pt-4 border-top d-flex flex-wrap gap-3 align-items-center justify-content-between">
                        <a href="{{ route('public.practice-areas') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> All Practice Areas
                        </a>
                        <a href="{{ route('public.home') }}#consultation" class="btn btn-glo-primary">
                            <i class="bi bi-calendar-check text-warning me-1"></i> Book Consultation for this Area
                        </a>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Retainer Callout -->
                    <div class="p-4 rounded-4 mb-4 text-white shadow-sm" style="background: linear-gradient(135deg, #14532D, #15803D); border: 2px solid #C5A059;">
                        <span class="badge bg-warning text-dark fw-bold mb-2">CORPORATE RETAINER</span>
                        <h4 class="text-white mb-2" style="font-family: 'Cinzel', serif;">Dedicated Counsel</h4>
                        <p class="small text-white-50 mb-3" style="line-height: 1.6;">
                            Integrate this legal service under our monthly external in-house legal counsel structure with priority SLAs and transparent billing.
                        </p>
                        <a href="{{ route('public.page', 'corporate-retainer') }}" class="btn btn-glo-gold btn-sm w-100 fw-bold">
                            Explore Retainer Plans &rarr;
                        </a>
                    </div>

                    <!-- Other Practice Areas -->
                    <div class="p-4 rounded-4 bg-light border">
                        <h5 class="fw-bold mb-3" style="font-family: 'Cinzel', serif;">Other Practice Areas</h5>
                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                            @foreach($otherPracticeAreas as $opa)
                                <li>
                                    <a href="{{ route('public.practice-area', $opa->slug) }}" class="text-dark text-decoration-none d-flex align-items-center justify-content-between p-2 rounded hover-bg-white" style="transition: background 0.2s;">
                                        <span class="small fw-semibold">{{ $opa->trans('title') }}</span>
                                        <i class="bi bi-chevron-right text-success small"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Direct Contact Card -->
                    <div class="p-4 rounded-4 bg-light border mt-4">
                        <h5 class="fw-bold mb-2" style="font-family: 'Cinzel', serif;">Direct Consultation</h5>
                        <p class="small text-muted mb-3">Speak directly with our managing partners for confidential case intake.</p>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-telephone text-success"></i>
                            <span class="small fw-bold">{{ setting('contact_phone', '+67078743386') }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-whatsapp text-success"></i>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('contact_whatsapp', '67078743386')) }}" target="_blank" class="small fw-bold text-success text-decoration-none">
                                {{ setting('contact_whatsapp', '+67078743386') }}
                            </a>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-envelope text-success"></i>
                            <span class="small">{{ setting('contact_email', 'info@gennylegal.com') }}</span>
                        </div>
                        <a href="{{ route('public.home') }}#consultation" class="btn btn-glo-outline btn-sm w-100">
                            {{ __('ui.book_consultation') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
