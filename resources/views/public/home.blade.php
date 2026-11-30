@extends('public.layouts.app')

@section('title', 'Genny Legal Office — Strategic Corporate & Investment Legal Counsel in Timor-Leste')

@section('content')

    <!-- 1. HERO SLIDER (Slider Revolution Style) -->
    <section class="rev-slider-container" id="hero-slider">
        @if(isset($sliders) && $sliders->count() > 0)
            @foreach($sliders as $index => $slider)
                <div class="rev-slide {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}">
                    <div class="rev-bg-image" style="background-image: url('{{ $slider->bg_image ?? 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=1920&auto=format&fit=crop' }}');"></div>
                    <div class="rev-overlay"></div>
                    <div class="container h-100 d-flex align-items-center">
                        <div class="row w-100">
                            <div class="col-lg-9 {{ $slider->layer_alignment === 'center' ? 'mx-auto text-center' : ($slider->layer_alignment === 'right' ? 'ms-auto text-end' : '') }} rev-content">
                                
                                @if(!empty($slider->trans('badge_text')))
                                    <div class="layer-badge">
                                        <i class="bi bi-shield-check me-2"></i> {{ $slider->trans('badge_text') }}
                                    </div>
                                @endif

                                <h1 class="layer-title">
                                    {{ $slider->trans('title') }}
                                </h1>

                                @if(!empty($slider->trans('subtitle')))
                                    <div class="layer-subtitle">
                                        {{ $slider->trans('subtitle') }}
                                    </div>
                                @endif

                                @if(!empty($slider->trans('description')))
                                    <p class="layer-desc {{ $slider->layer_alignment === 'center' ? 'mx-auto' : '' }}">
                                        {{ $slider->trans('description') }}
                                    </p>
                                @endif

                                <div class="layer-actions d-flex flex-wrap gap-3 {{ $slider->layer_alignment === 'center' ? 'justify-content-center' : '' }}">
                                    @if(!empty($slider->trans('cta_button_text')))
                                        <a href="{{ $slider->cta_button_url ?? '#consultation' }}" class="btn btn-glo-gold btn-lg d-inline-flex align-items-center gap-2">
                                            <span>{{ $slider->trans('cta_button_text') }}</span>
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                    @endif

                                    @if(!empty($slider->trans('secondary_button_text')))
                                        <a href="{{ $slider->secondary_button_url ?? '#practice-areas' }}" class="btn btn-outline-light btn-lg d-inline-flex align-items-center gap-2">
                                            <span>{{ $slider->trans('secondary_button_text') }}</span>
                                        </a>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Slider Arrows -->
            <button class="rev-nav-btn rev-nav-prev" id="slider-prev" aria-label="Previous Slide">
                <i class="bi bi-chevron-left fs-5"></i>
            </button>
            <button class="rev-nav-btn rev-nav-next" id="slider-next" aria-label="Next Slide">
                <i class="bi bi-chevron-right fs-5"></i>
            </button>

            <!-- Slider Pagination Bullets -->
            <div class="rev-bullets" id="slider-bullets">
                @foreach($sliders as $index => $slider)
                    <div class="rev-bullet {{ $index === 0 ? 'active' : '' }}" data-bullet="{{ $index }}"></div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- 2. ABOUT US & VALUE PROPOSITION -->
    <section class="py-5 bg-white position-relative" id="about">
        <div class="container py-lg-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=900&auto=format&fit=crop" alt="Genny Legal Office" class="img-fluid rounded-4 shadow-lg w-100" style="object-fit: cover; max-height: 480px;">
                        
                        <div class="position-absolute bottom-0 start-0 m-4 p-3 bg-white rounded-3 shadow-lg border-start border-4 border-success d-none d-sm-flex align-items-center gap-3" style="max-width: 380px;">
                            <div class="bg-light p-2 rounded text-success">
                                <i class="bi bi-patch-check-fill fs-2" style="color: #15803D;"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark small" style="font-family: 'Cinzel', serif;">GENNY LEGAL OFFICE</div>
                                <div class="text-muted" style="font-size: 0.775rem;">Providing statutory certainty & corporate protection in Timor-Leste</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <span class="section-tag">{{ __('ui.about_subtitle') }}</span>
                    <h2 class="section-title">{{ __('ui.about_title') }}</h2>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        Headquartered in Dili, Timor-Leste, <strong>Genny Legal Office (GLO)</strong> redefines corporate legal advisory for ambitious corporations, tech startups, and international investors. Led by <strong>Dr. Eugenia Brandao Dasilva, SH., M.Hum.</strong>, our firm blends acute statutory mastery with agile commercial strategy.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Statutory Certainty</h6>
                                    <p class="text-muted small mb-0">Grounding every business move in authoritative jurisprudence and compliance.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Fee Transparency</h6>
                                    <p class="text-muted small mb-0">Predictable monthly retainers and fixed contract review milestones.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">48-Hour SLAs</h6>
                                    <p class="text-muted small mb-0">Rapid legal opinion turnarounds for critical cross-border deals.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Multilingual Team</h6>
                                    <p class="text-muted small mb-0">Fluent in English, Portuguese, Tetum, and Indonesian jurisdictions.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('public.page', 'about-us') }}" class="btn btn-glo-primary">{{ __('ui.learn_more') }}</a>
                        <a href="#consultation" class="btn btn-glo-outline">{{ __('ui.consult_expert') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2.5. PARTNERS & STRATEGIC ALLIANCES SHOWCASE -->
    @if(isset($partners) && $partners->count() > 0)
    <section class="py-4 border-top border-bottom" style="background-color: #F8FAFC;">
        <div class="container py-2">
            <div class="text-center mb-3">
                <span class="text-uppercase fw-bold text-muted small" style="letter-spacing: 0.14em; font-size: 0.725rem;">
                    Institutional Clients & Strategic Ecosystem Alliances in Timor-Leste
                </span>
            </div>
            <div class="row align-items-center justify-content-center g-4 text-center">
                @foreach($partners as $partner)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ $partner->website_url ?? '#' }}" {{ $partner->website_url ? 'target="_blank"' : '' }} class="text-decoration-none d-flex flex-column align-items-center p-2 rounded partner-logo-card" style="transition: all 0.25s ease;" title="{{ $partner->name }} - {{ $partner->trans('category') }}">
                            <div class="bg-white border rounded-3 p-2 shadow-sm d-flex align-items-center justify-content-center" style="width: 100%; height: 55px;">
                                @if($partner->logo_path)
                                    <img src="{{ $partner->logo_path }}" alt="{{ $partner->name }}" style="max-height: 40px; max-width: 100px; object-fit: contain;">
                                @else
                                    <span class="fw-bold text-dark small">{{ $partner->name }}</span>
                                @endif
                            </div>
                            <span class="small fw-semibold text-secondary mt-1 text-truncate" style="font-size: 0.725rem; max-width: 140px;">{{ $partner->name }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 3. THE PROCESS: FOUR STEPS FORWARD -->
    <section class="py-5" style="background-color: var(--primary-light);">
        <div class="container py-lg-4">
            <div class="text-center mb-5">
                <span class="section-tag">{{ __('ui.why_choose_us') }}</span>
                <h2 class="section-title">{{ __('ui.steps_title') }}</h2>
                <p class="section-subtitle mx-auto">{{ __('ui.steps_subtitle') }}</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="step-box h-100">
                        <div class="step-number">01</div>
                        <h5 class="fw-bold mb-2">{{ __('ui.step_1_title') }}</h5>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">{{ __('ui.step_1_desc') }}</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-box h-100">
                        <div class="step-number">02</div>
                        <h5 class="fw-bold mb-2">{{ __('ui.step_2_title') }}</h5>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">{{ __('ui.step_2_desc') }}</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-box h-100">
                        <div class="step-number">03</div>
                        <h5 class="fw-bold mb-2">{{ __('ui.step_3_title') }}</h5>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">{{ __('ui.step_3_desc') }}</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-box h-100">
                        <div class="step-number">04</div>
                        <h5 class="fw-bold mb-2">{{ __('ui.step_4_title') }}</h5>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">{{ __('ui.step_4_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. PRACTICE AREAS SECTION -->
    <section class="py-5 bg-white" id="practice-areas">
        <div class="container py-lg-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
                <div>
                    <span class="section-tag">{{ __('ui.practice_areas') }}</span>
                    <h2 class="section-title mb-0">{{ __('ui.practice_title') }}</h2>
                    <p class="section-subtitle mt-2 mb-0">{{ __('ui.practice_subtitle') }}</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="{{ route('public.practice-areas') }}" class="btn btn-glo-outline btn-sm">{{ __('ui.view_all') }} <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>

            <div class="row g-4">
                @if(isset($practiceAreas) && $practiceAreas->count() > 0)
                    @foreach($practiceAreas as $practice)
                        <div class="col-lg-4 col-md-6">
                            <div class="card-practice">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="practice-icon">
                                            <i class="bi {{ $practice->icon }}"></i>
                                        </div>
                                        @if(!empty($practice->trans('category')))
                                            <span class="badge bg-light text-success border border-success-subtle px-2 py-1 small">{{ $practice->trans('category') }}</span>
                                        @endif
                                    </div>
                                    <h5 class="fw-bold mb-2" style="font-family: 'Cinzel', serif; font-size: 1.15rem;">
                                        <a href="{{ route('public.practice-area', $practice->slug) }}" class="text-dark text-decoration-none hover-primary">
                                            {{ $practice->trans('title') }}
                                        </a>
                                    </h5>
                                    <p class="text-muted small mb-3" style="line-height: 1.7;">
                                        {{ $practice->trans('excerpt') }}
                                    </p>

                                    @if(is_array($practice->key_features) && count($practice->key_features) > 0)
                                        <ul class="list-unstyled small text-muted mb-4">
                                            @foreach(array_slice($practice->key_features, 0, 3) as $feature)
                                                <li class="mb-1 d-flex align-items-center gap-2">
                                                    <i class="bi bi-check2 text-success fw-bold"></i>
                                                    <span>{{ $feature }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                                <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                                    <a href="{{ route('public.practice-area', $practice->slug) }}" class="text-success fw-bold small text-decoration-none">
                                        {{ __('ui.read_more') }} <i class="bi bi-arrow-right"></i>
                                    </a>
                                    <a href="#consultation" class="btn btn-sm btn-outline-secondary px-2 py-1" style="font-size: 0.75rem;">
                                        <i class="bi bi-chat-dots me-1"></i> {{ __('ui.consultation') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- 5. OUR TEAM & ADVOCATES -->
    <section class="py-5" style="background-color: #F8FAFC;" id="team">
        <div class="container py-lg-4">
            <div class="text-center mb-5">
                <span class="section-tag">{{ __('ui.team') }}</span>
                <h2 class="section-title">{{ __('ui.team_title') }}</h2>
                <p class="section-subtitle mx-auto">{{ __('ui.team_subtitle') }}</p>
            </div>

            <div class="row g-4 justify-content-center">
                @if(isset($teamMembers) && $teamMembers->count() > 0)
                    @foreach($teamMembers as $member)
                        <div class="col-lg-4 col-md-6">
                            <div class="team-card h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="team-img-wrap">
                                        <img src="{{ $member->photo ?? 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=800&auto=format&fit=crop' }}" alt="{{ $member->full_name }}">
                                    </div>
                                    <div class="p-4">
                                        <h5 class="fw-bold mb-1" style="font-family: 'Cinzel', serif;">{{ $member->full_name }}</h5>
                                        <div class="text-success small fw-semibold mb-3">{{ $member->trans('role') }}</div>
                                        <p class="text-muted small mb-3" style="line-height: 1.6;">
                                            {{ Str::limit($member->trans('bio'), 150) }}
                                        </p>
                                        @if(!empty($member->trans('specialization')))
                                            <div class="p-2 rounded bg-light small text-muted border-start border-3 border-warning">
                                                <strong>Focus:</strong> {{ $member->trans('specialization') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="px-4 pb-4 pt-0 d-flex justify-content-between align-items-center">
                                    <div class="d-flex gap-2">
                                        @if($member->email)
                                            <a href="mailto:{{ $member->email }}" class="btn btn-sm btn-outline-success rounded-circle" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-envelope"></i></a>
                                        @endif
                                        @if($member->linkedin_url)
                                            <a href="{{ $member->linkedin_url }}" target="_blank" class="btn btn-sm btn-outline-success rounded-circle" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-linkedin-in"></i></a>
                                        @endif
                                    </div>
                                    <a href="#consultation" class="btn btn-sm btn-glo-outline py-1 px-3" style="font-size: 0.8rem;">
                                        {{ __('ui.consult_expert') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- 6. LATEST LEGAL INSIGHTS / BLOG -->
    <section class="py-5 bg-white" id="articles">
        <div class="container py-lg-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
                <div>
                    <span class="section-tag">{{ __('ui.articles') }}</span>
                    <h2 class="section-title mb-0">{{ __('ui.articles_title') }}</h2>
                    <p class="section-subtitle mt-2 mb-0">{{ __('ui.articles_subtitle') }}</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="{{ route('public.blog') }}" class="btn btn-glo-outline btn-sm">Explore Blog & Insights <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>

            <div class="row g-4">
                @if(isset($latestArticles) && $latestArticles->count() > 0)
                    @foreach($latestArticles as $article)
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden d-flex flex-column justify-content-between" style="border: 1px solid #e2e8f0 !important;">
                                <div>
                                    <div style="height: 200px; overflow: hidden;">
                                        <img src="{{ $article->featured_image ?? 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=800&auto=format&fit=crop' }}" alt="{{ $article->trans('title') }}" class="w-100 h-100" style="object-fit: cover;">
                                    </div>
                                    <div class="p-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            @php
                                                $categoryName = $article->blogCategory?->trans('name') ?? $article->trans('category') ?? 'Legal Brief';
                                            @endphp
                                            <span class="badge bg-success-subtle text-success small px-2 py-1">{{ $categoryName }}</span>
                                            <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i> {{ $article->published_at ? $article->published_at->format('M d, Y') : date('M d, Y') }}</span>
                                        </div>
                                        <h5 class="fw-bold mb-2" style="font-family: 'Cinzel', serif; font-size: 1.1rem; line-height: 1.35;">
                                            <a href="{{ route('public.blog.show', $article->slug) }}" class="text-dark text-decoration-none hover-primary">
                                                {{ $article->trans('title') }}
                                            </a>
                                        </h5>
                                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                                            {{ Str::limit($article->trans('excerpt'), 120) }}
                                        </p>
                                    </div>
                                </div>
                                <div class="px-4 pb-4 pt-0 d-flex justify-content-between align-items-center border-top pt-3">
                                    <span class="text-muted small"><i class="bi bi-person me-1"></i> {{ $article->author_name }}</span>
                                    <a href="{{ route('public.blog.show', $article->slug) }}" class="text-success fw-bold small text-decoration-none">
                                        {{ __('ui.read_more') }} &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- 6.5. CLIENT TESTIMONIALS & ENDORSEMENTS -->
    @if(isset($testimonials) && $testimonials->count() > 0)
    <section class="py-5" style="background: linear-gradient(180deg, #F8FAFC 0%, #ECFDF5 100%);" id="testimonials">
        <div class="container py-lg-4">
            <div class="text-center mb-5">
                <span class="section-tag">Client Endorsements</span>
                <h2 class="section-title">What Our Clients Say</h2>
                <p class="section-subtitle mx-auto">Proven counsel in corporate structuring, cross-border commercial ventures, and regulatory advocacy in Timor-Leste.</p>
            </div>

            <div class="row g-4">
                @foreach($testimonials as $testi)
                    <div class="col-lg-6">
                        <div class="card h-100 border-0 rounded-4 shadow-sm p-4 d-flex flex-column justify-content-between" style="background: #ffffff; border-left: 4px solid #15803D !important;">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="text-warning">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $testi->rating ? '-fill' : '' }}"></i>
                                        @endfor
                                    </div>
                                    <i class="bi bi-quote text-success fs-2 opacity-25"></i>
                                </div>
                                <p class="text-secondary fst-italic mb-4" style="line-height: 1.8; font-size: 0.95rem;">
                                    &ldquo;{{ $testi->trans('content') }}&rdquo;
                                </p>
                            </div>

                            <div class="d-flex align-items-center gap-3 pt-3 border-top">
                                <div class="rounded-circle overflow-hidden flex-shrink-0 border border-2 border-success-subtle shadow-sm" style="width: 50px; height: 50px;">
                                    <img src="{{ $testi->client_avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($testi->client_name) . '&background=15803d&color=fff' }}" alt="{{ $testi->client_name }}" class="w-100 h-100" style="object-fit: cover;">
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark" style="font-family: 'Cinzel', serif;">{{ $testi->client_name }}</h6>
                                    <div class="text-success small fw-medium">{{ $testi->trans('client_position') }}</div>
                                    @if($testi->client_company)
                                        <div class="text-muted small" style="font-size: 0.75rem;">{{ $testi->client_company }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 7. CONSULTATION / INTAKE FORM & DIRECT CONTACT -->
    <section class="py-5" style="background: linear-gradient(135deg, #0b331b 0%, #14532D 100%); color: #ffffff;" id="consultation">
        <div class="container py-lg-4">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5">
                    <span class="badge bg-warning text-dark px-3 py-1 fw-bold text-uppercase mb-3" style="letter-spacing: 0.1em;">CONFIDENTIAL INTAKE</span>
                    <h2 class="text-white mb-3" style="font-family: 'Cinzel', serif; font-size: 2.25rem;">
                        {{ __('ui.form_title') }}
                    </h2>
                    <p class="text-white-50 mb-4" style="line-height: 1.8;">
                        {{ __('ui.form_subtitle') }} Whether you require a fast-track 48-hour contract audit, foreign direct investment licensing, or long-term corporate retainer representation, our partners respond within 24 hours.
                    </p>

                    <div class="d-flex flex-column gap-3 mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-white text-success d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="bi bi-geo-alt fs-5 text-success"></i>
                            </div>
                            <div>
                                <div class="text-warning small fw-bold text-uppercase">Headquarters</div>
                                <div class="text-white small">{{ setting('address', 'Rua de Nu Laran, Bairo Pite, Dili, Timor-Leste') }}</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-white text-success d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="bi bi-whatsapp fs-5 text-success"></i>
                            </div>
                            <div>
                                <div class="text-warning small fw-bold text-uppercase">Direct WhatsApp Consultation</div>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('contact_whatsapp', '67078743386')) }}" target="_blank" class="text-white small text-decoration-none fw-semibold">
                                    {{ setting('contact_whatsapp', '+67078743386') }}
                                </a>
                            </div>
                        </div>

                        <!-- WhatsApp Call to Action Card -->
                        <div class="p-3 rounded-3 mt-2" style="background: rgba(37, 211, 102, 0.12); border: 1px solid rgba(37, 211, 102, 0.35);">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-whatsapp text-success fs-5"></i>
                                <span class="text-white fw-bold small">Instant WhatsApp Consultation</span>
                            </div>
                            <p class="text-white-50 small mb-3" style="font-size: 0.775rem; line-height: 1.5;">
                                Connect directly with our managing advocates for immediate legal advisory or urgent case evaluation.
                            </p>
                            @php
                                $homeWaPhone = preg_replace('/[^0-9]/', '', setting('contact_whatsapp', '67078743386'));
                                $homeWaText = urlencode(app()->getLocale() === 'id' ? 'Halo Genny Legal Office, saya ingin berkonsultasi mengenai layanan hukum di Timor-Leste.' : (app()->getLocale() === 'pt' ? 'Olá Genny Legal Office, gostaria de agendar uma consulta jurídica em Timor-Leste.' : (app()->getLocale() === 'tet' ? 'Ola Genny Legal Office, ha\'u hakarak halo konsultasaun legál iha Timor-Leste.' : 'Hello Genny Legal Office, I would like to consult regarding your legal services in Timor-Leste.')));
                            @endphp
                            <a href="https://wa.me/{{ $homeWaPhone }}?text={{ $homeWaText }}" target="_blank" class="btn btn-sm w-100 fw-bold d-flex align-items-center justify-content-center gap-2 shadow-sm" style="background-color: #25D366; color: #072613; padding: 0.5rem 1rem;">
                                <i class="bi bi-whatsapp fs-6"></i>
                                <span>Chat with Counsel on WhatsApp</span>
                            </a>
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-white text-success d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="bi bi-envelope fs-5 text-success"></i>
                            </div>
                            <div>
                                <div class="text-warning small fw-bold text-uppercase">Institutional Inquiries</div>
                                <div class="text-white small">{{ setting('contact_email', 'info@gennylegal.com') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="bg-white text-dark p-4 p-md-5 rounded-4 shadow-lg">
                        <h4 class="fw-bold mb-3" style="font-family: 'Cinzel', serif; color: var(--primary-forest);">Case Assessment Form</h4>
                        <p class="text-muted small mb-4">Please submit your commercial inquiry below. All communications are protected under professional legal privilege.</p>

                        <form action="{{ route('public.contact.store') }}" method="POST" id="consultation-form">
                            @csrf
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">{{ __('ui.name') }} <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" required placeholder="Dr. / Mr. / Ms. Full Name" value="{{ old('name') }}">
                                    @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">{{ __('ui.email') }} <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" required placeholder="corporate@company.com" value="{{ old('email') }}">
                                    @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">{{ __('ui.phone') }}</label>
                                    <input type="text" name="phone" class="form-control" placeholder="+670 ... / WhatsApp" value="{{ old('phone') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">{{ __('ui.select_practice_area') }}</label>
                                    <select name="practice_area_id" class="form-select">
                                        <option value="">-- {{ __('ui.select_practice_area') }} --</option>
                                        @if(isset($practiceAreas))
                                            @foreach($practiceAreas as $pa)
                                                <option value="{{ $pa->id }}">{{ $pa->trans('title') }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">{{ __('ui.subject') }} <span class="text-danger">*</span></label>
                                    <input type="text" name="subject" class="form-control" required placeholder="e.g. Cross-Border Contract Review / SERVE Registration" value="{{ old('subject') }}">
                                    @error('subject') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">{{ __('ui.message') }} <span class="text-danger">*</span></label>
                                    <textarea name="message" class="form-control" rows="4" required placeholder="Brief outline of the commercial scenario, relevant deadlines, and documentation available...">{{ old('message') }}</textarea>
                                    @error('message') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-glo-primary w-100 py-3 fw-bold d-flex align-items-center justify-content-center gap-2">
                                        <i class="bi bi-shield-lock-fill text-warning"></i>
                                        <span>{{ __('ui.submit_inquiry') }}</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('scripts')
<script>
    // REVOLUTION SLIDER CONTROLLER
    document.addEventListener('DOMContentLoaded', function () {
        const slides = document.querySelectorAll('.rev-slide');
        const bullets = document.querySelectorAll('.rev-bullet');
        const prevBtn = document.getElementById('slider-prev');
        const nextBtn = document.getElementById('slider-next');
        let currentSlide = 0;
        let slideInterval = null;

        if (slides.length <= 1) {
            if (prevBtn) prevBtn.style.display = 'none';
            if (nextBtn) nextBtn.style.display = 'none';
            return;
        }

        function showSlide(index) {
            slides.forEach((s) => s.classList.remove('active'));
            bullets.forEach((b) => b.classList.remove('active'));

            currentSlide = (index + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
            if (bullets[currentSlide]) {
                bullets[currentSlide].classList.add('active');
            }
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        function startAutoplay() {
            stopAutoplay();
            slideInterval = setInterval(nextSlide, 6500);
        }

        function stopAutoplay() {
            if (slideInterval) clearInterval(slideInterval);
        }

        if (nextBtn) nextBtn.addEventListener('click', function () { nextSlide(); startAutoplay(); });
        if (prevBtn) prevBtn.addEventListener('click', function () { prevSlide(); startAutoplay(); });

        bullets.forEach((bullet) => {
            bullet.addEventListener('click', function () {
                const idx = parseInt(this.getAttribute('data-bullet'));
                showSlide(idx);
                startAutoplay();
            });
        });

        // Pause on mouse hover
        const sliderContainer = document.getElementById('hero-slider');
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', stopAutoplay);
            sliderContainer.addEventListener('mouseleave', startAutoplay);
        }

        startAutoplay();
    });
</script>
@endsection
