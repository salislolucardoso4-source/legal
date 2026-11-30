@extends('public.layouts.app')

@section('title', 'Legal Insights & Regulatory Updates — Genny Legal Office')

@section('content')
    <!-- Banner -->
    <div class="py-5" style="background: linear-gradient(135deg, #0b331b 0%, #14532D 100%); color: #ffffff;">
        <div class="container py-4">
            <span class="badge bg-warning text-dark px-3 py-1 fw-bold text-uppercase mb-2">{{ __('ui.articles') }}</span>
            <h1 class="text-white fw-bold mb-2" style="font-family: 'Cinzel', serif;">{{ __('ui.articles_title') }}</h1>
            <p class="text-white-50 lead mb-0">{{ __('ui.articles_subtitle') }}</p>
        </div>
    </div>

    <!-- Articles & Blog List -->
    <section class="py-5 bg-white">
        <div class="container py-lg-4">

            <!-- Category Filter Tabs -->
            @if(isset($categories) && $categories->count() > 0)
                <div class="d-flex flex-wrap gap-2 justify-content-center mb-5">
                    <a href="{{ route('public.blog') }}" class="btn btn-sm rounded-pill px-3 py-2 fw-semibold {{ empty($selectedCategory) ? 'btn-success text-white shadow-sm' : 'btn-outline-secondary' }}">
                        <i class="bi bi-grid-fill me-1"></i> All Insights
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('public.blog', ['category' => $cat->slug]) }}" class="btn btn-sm rounded-pill px-3 py-2 fw-semibold {{ $selectedCategory === $cat->slug ? 'btn-success text-white shadow-sm' : 'btn-outline-secondary' }}">
                            {{ $cat->trans('name') }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="row g-4">
                @if(isset($articles) && $articles->count() > 0)
                    @foreach($articles as $article)
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden d-flex flex-column justify-content-between" style="border: 1px solid #e2e8f0 !important;">
                                <div>
                                    <div style="height: 220px; overflow: hidden;">
                                        <img src="{{ $article->featured_image ?? 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=800&auto=format&fit=crop' }}" alt="{{ $article->trans('title') }}" class="w-100 h-100" style="object-fit: cover;">
                                    </div>
                                    <div class="p-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            @php
                                                $categoryName = $article->blogCategory?->trans('name') ?? $article->trans('category') ?? 'Legal Analysis';
                                            @endphp
                                            <span class="badge bg-success-subtle text-success small px-2 py-1">{{ $categoryName }}</span>
                                            <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i> {{ $article->published_at ? $article->published_at->format('M d, Y') : date('M d, Y') }}</span>
                                        </div>
                                        <h5 class="fw-bold mb-2" style="font-family: 'Cinzel', serif; font-size: 1.15rem; line-height: 1.35;">
                                            <a href="{{ route('public.blog.show', $article->slug) }}" class="text-dark text-decoration-none hover-primary">
                                                {{ $article->trans('title') }}
                                            </a>
                                        </h5>
                                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                                            {{ Str::limit($article->trans('excerpt'), 130) }}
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
                @else
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-journal-x fs-1 text-muted d-block mb-3"></i>
                        <p class="text-muted fw-semibold">No articles or legal updates found in this category.</p>
                        <a href="{{ route('public.blog') }}" class="btn btn-outline-success btn-sm">View All Articles</a>
                    </div>
                @endif
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                {{ $articles->links() }}
            </div>
        </div>
    </section>
@endsection
