@extends('admin.layouts.app')

@section('title', 'Edit Legal Article')
@section('page_title', 'Edit Article: ' . $article->trans('title'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.articles.index') }}" class="text-success text-decoration-none">Articles</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-pencil-square text-success me-2"></i> Edit Legal Article</h5>
            
            <button type="button" class="btn btn-auto-translate btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-translate"></i>
                <span>Auto-Translate (Google API)</span>
            </button>
        </div>

        <form action="{{ route('admin.articles.update', $article->id) }}" method="POST">
            @csrf
            @method('PUT')
            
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
                    @foreach(['en', 'id', 'pt', 'tet'] as $locale)
                        <div class="tab-pane fade {{ $locale === 'en' ? 'show active' : '' }}" id="content-{{ $locale }}" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Article Title ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                                    <input type="text" name="title[{{ $locale }}]" class="form-control" {{ $locale === 'en' ? 'required' : '' }} value="{{ old('title.' . $locale, $article->title[$locale] ?? '') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Category / Topic ({{ strtoupper($locale) }})</label>
                                    <input type="text" name="category[{{ $locale }}]" class="form-control" value="{{ old('category.' . $locale, $article->category[$locale] ?? '') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Short Excerpt ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                                    <textarea name="excerpt[{{ $locale }}]" class="form-control" rows="2" {{ $locale === 'en' ? 'required' : '' }}>{{ old('excerpt.' . $locale, $article->excerpt[$locale] ?? '') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Full Editorial Content (HTML) ({{ strtoupper($locale) }}) {{ $locale === 'en' ? '*' : '' }}</label>
                                    <textarea name="content[{{ $locale }}]" class="form-control font-monospace" rows="10" {{ $locale === 'en' ? 'required' : '' }}>{{ old('content.' . $locale, $article->content[$locale] ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Article Attributes -->
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-gear text-success me-2"></i> Publishing Details & Attribution</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">URL Slug</label>
                        <input type="text" name="slug" class="form-control" required value="{{ old('slug', $article->slug) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Blog Category</label>
                        <select name="blog_category_id" class="form-select">
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('blog_category_id', $article->blog_category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->getTranslation('name', 'en') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Author Name <span class="text-danger">*</span></label>
                        <input type="text" name="author_name" class="form-control" required value="{{ old('author_name', $article->author_name) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Featured Image URL</label>
                        <input type="text" name="featured_image" class="form-control" value="{{ old('featured_image', $article->featured_image) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Publication Date</label>
                        <input type="date" name="published_at" class="form-control" value="{{ old('published_at', $article->published_at ? $article->published_at->format('Y-m-d') : date('Y-m-d')) }}">
                    </div>

                    <div class="col-12 pt-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" {{ $article->is_published ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_published">Publish Online Immediately</label>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between">
                <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success fw-bold px-4">
                    <i class="bi bi-check-lg me-1"></i> Update Article
                </button>
            </div>
        </form>
    </div>
@endsection
