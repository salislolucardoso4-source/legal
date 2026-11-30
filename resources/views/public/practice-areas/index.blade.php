@extends('public.layouts.app')

@section('title', 'Practice Areas — Genny Legal Office')

@section('content')
    <!-- Page Header Banner -->
    <div class="py-5" style="background: linear-gradient(135deg, #0b331b 0%, #14532D 100%); color: #ffffff;">
        <div class="container py-4">
            <span class="badge bg-warning text-dark px-3 py-1 fw-bold text-uppercase mb-2">{{ __('ui.practice_areas') }}</span>
            <h1 class="text-white fw-bold mb-2" style="font-family: 'Cinzel', serif;">{{ __('ui.practice_title') }}</h1>
            <p class="text-white-50 lead mb-0">{{ __('ui.practice_subtitle') }}</p>
        </div>
    </div>

    <!-- Practice Areas Grid -->
    <section class="py-5 bg-white">
        <div class="container py-lg-4">
            <div class="row g-4">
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
                                <h5 class="fw-bold mb-2" style="font-family: 'Cinzel', serif; font-size: 1.2rem;">
                                    <a href="{{ route('public.practice-area', $practice->slug) }}" class="text-dark text-decoration-none">
                                        {{ $practice->trans('title') }}
                                    </a>
                                </h5>
                                <p class="text-muted small mb-3" style="line-height: 1.7;">
                                    {{ $practice->trans('excerpt') }}
                                </p>

                                @if(is_array($practice->key_features) && count($practice->key_features) > 0)
                                    <ul class="list-unstyled small text-muted mb-4">
                                        @foreach(array_slice($practice->key_features, 0, 4) as $feature)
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
                                    {{ __('ui.read_more') }} &rarr;
                                </a>
                                <a href="{{ route('public.home') }}#consultation" class="btn btn-sm btn-outline-secondary px-2 py-1" style="font-size: 0.75rem;">
                                    <i class="bi bi-chat-dots me-1"></i> {{ __('ui.consultation') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
