@extends('public.layouts.app')

@section('title', $article->trans('title') . ' — Genny Legal Office')

@section('content')
    <!-- Banner -->
    <div class="py-5" style="background: linear-gradient(135deg, #0b331b 0%, #14532D 100%); color: #ffffff;">
        <div class="container py-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('public.home') }}" class="text-white-50 text-decoration-none">{{ __('ui.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('public.articles') }}" class="text-white-50 text-decoration-none">{{ __('ui.articles') }}</a></li>
                    <li class="breadcrumb-item active text-warning" aria-current="page">{{ Str::limit($article->trans('title'), 45) }}</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center gap-3 mb-2">
                @php
                    $categoryName = $article->blogCategory?->trans('name') ?? $article->trans('category') ?? 'Legal Analysis';
                @endphp
                <span class="badge bg-warning text-dark px-3 py-1 fw-bold">{{ $categoryName }}</span>
                <span class="text-white-50 small"><i class="bi bi-calendar3 me-1"></i> {{ $article->published_at ? $article->published_at->format('F d, Y') : date('F d, Y') }}</span>
                <span class="text-white-50 small"><i class="bi bi-eye me-1"></i> {{ $article->views_count }} views</span>
            </div>
            <h1 class="text-white fw-bold mb-2" style="font-family: 'Cinzel', serif; max-width: 900px;">{{ $article->trans('title') }}</h1>
            <p class="text-white-50 lead mb-0">{{ $article->trans('excerpt') }}</p>
        </div>
    </div>

    <!-- Article Content -->
    <section class="py-5 bg-white">
        <div class="container py-lg-4">
            <div class="row g-5">
                <div class="col-lg-8">
                    @if($article->featured_image)
                        <div class="mb-4 rounded-4 overflow-hidden shadow-sm" style="max-height: 440px;">
                            <img src="{{ $article->featured_image }}" alt="{{ $article->trans('title') }}" class="w-100 h-100" style="object-fit: cover;">
                        </div>
                    @endif

                    <!-- Author Bylines -->
                    <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 mb-4 border">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="bi bi-person-badge fs-4"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">{{ $article->author_name }}</div>
                            <div class="text-muted small">Genny Legal Office Editorial & Advisory Team</div>
                        </div>
                    </div>

                    <!-- Rich Text Body -->
                    <div class="article-content" style="line-height: 1.9; font-size: 1.05rem; color: #334155;">
                        {!! $article->trans('content') !!}
                    </div>

                    <!-- Consultation Box -->
                    <div class="mt-5 p-4 rounded-4 text-white" style="background: linear-gradient(135deg, #0b331b, #15803D); border: 2px solid #C5A059;">
                        <div class="row align-items-center g-3">
                            <div class="col-md-8">
                                <h4 class="text-white mb-2" style="font-family: 'Cinzel', serif;">Require Assistance with this Subject?</h4>
                                <p class="text-white-50 small mb-0">Our legal counsel can review your case posture and relevant corporate documentation within 48 hours.</p>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <a href="{{ route('public.home') }}#consultation" class="btn btn-glo-gold btn-sm fw-bold">
                                    {{ __('ui.consult_expert') }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <a href="{{ route('public.articles') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Back to All Articles
                        </a>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Categories Widget -->
                    @if(isset($categories) && $categories->count() > 0)
                        <div class="p-4 rounded-4 bg-light border mb-4">
                            <h5 class="fw-bold mb-3" style="font-family: 'Cinzel', serif;">Blog Categories</h5>
                            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                                @foreach($categories as $cat)
                                    <li>
                                        <a href="{{ route('public.blog', ['category' => $cat->slug]) }}" class="d-flex justify-content-between align-items-center text-dark text-decoration-none small py-1 px-2 rounded hover-primary {{ $article->blog_category_id === $cat->id ? 'bg-success-subtle fw-bold text-success' : '' }}">
                                            <span><i class="bi bi-tag me-1 text-success"></i> {{ $cat->trans('name') }}</span>
                                            <span class="badge bg-white text-muted border">{{ $cat->articles()->count() }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="p-4 rounded-4 bg-light border mb-4">
                        <h5 class="fw-bold mb-3" style="font-family: 'Cinzel', serif;">Recent Updates</h5>
                        <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                            @foreach($latestArticles as $lArt)
                                <li>
                                    <span class="text-muted small d-block mb-1"><i class="bi bi-clock me-1"></i> {{ $lArt->published_at ? $lArt->published_at->format('M d, Y') : date('M d, Y') }}</span>
                                    <a href="{{ route('public.article', $lArt->slug) }}" class="text-dark text-decoration-none fw-semibold small hover-primary" style="line-height: 1.4; display: block;">
                                        {{ $lArt->trans('title') }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="p-4 rounded-4 bg-light border text-center">
                        <i class="bi bi-envelope-paper-heart fs-1 text-success mb-2 d-block"></i>
                        <h5 class="fw-bold mb-2" style="font-family: 'Cinzel', serif;">Legal Newsletter</h5>
                        <p class="text-muted small mb-3">Stay informed on statutory developments and regulatory decrees in Timor-Leste.</p>
                        <a href="{{ route('public.home') }}#consultation" class="btn btn-glo-primary btn-sm w-100">
                            Subscribe for Updates
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
