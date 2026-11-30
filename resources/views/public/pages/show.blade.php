@extends('public.layouts.app')

@section('title', $page->trans('meta_title') ?: ($page->trans('title') . ' — Genny Legal Office'))
@section('meta_description', $page->trans('meta_description') ?: $page->trans('excerpt'))

@section('content')
    <!-- Banner -->
    <div class="py-5" style="background: linear-gradient(135deg, #0b331b 0%, #14532D 100%); color: #ffffff;">
        <div class="container py-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('public.home') }}" class="text-white-50 text-decoration-none">{{ __('ui.home') }}</a></li>
                    <li class="breadcrumb-item active text-warning" aria-current="page">{{ $page->trans('title') }}</li>
                </ol>
            </nav>
            <h1 class="text-white fw-bold mb-2" style="font-family: 'Cinzel', serif;">{{ $page->trans('title') }}</h1>
            @if(!empty($page->trans('excerpt')))
                <p class="text-white-50 lead mb-0">{{ $page->trans('excerpt') }}</p>
            @endif
        </div>
    </div>

    <!-- Page Content -->
    <section class="py-5 bg-white">
        <div class="container py-lg-4">
            <div class="row g-5">
                <div class="col-lg-8 mx-auto">
                    @if($page->banner_image)
                        <div class="mb-4 rounded-4 overflow-hidden shadow-sm" style="max-height: 400px;">
                            <img src="{{ $page->banner_image }}" alt="{{ $page->trans('title') }}" class="w-100 h-100" style="object-fit: cover;">
                        </div>
                    @endif

                    <div class="page-content" style="line-height: 1.9; font-size: 1.05rem; color: #334155;">
                        {!! $page->trans('content') !!}
                    </div>

                    <!-- Consultation Box -->
                    <div class="mt-5 p-4 rounded-4 bg-light border text-center">
                        <h4 class="fw-bold mb-2" style="font-family: 'Cinzel', serif; color: var(--primary-forest);">Contact Our Legal Team</h4>
                        <p class="text-muted small mb-3">Reach out to our partners for specialized counsel on corporate structuring or dispute resolution.</p>
                        <a href="{{ route('public.home') }}#consultation" class="btn btn-glo-primary btn-sm px-4 py-2">
                            {{ __('ui.book_consultation') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
