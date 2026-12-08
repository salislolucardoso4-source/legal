@php
    $currentLocale = app()->getLocale();
    $variant = $variant ?? 'topbar'; // 'topbar' | 'navbar' | 'mobile'

    if (isset($activeLanguages) && $activeLanguages->count() > 0) {
        $langList = $activeLanguages;
    } else {
        $langList = collect([
            (object) ['code' => 'en',  'name' => 'English',          'native_name' => 'Default',     'flag_code' => 'gb', 'flag_image' => null],
            (object) ['code' => 'id',  'name' => 'Bahasa Indonesia', 'native_name' => 'Indonesia',   'flag_code' => 'id', 'flag_image' => null],
            (object) ['code' => 'pt',  'name' => 'Português',        'native_name' => 'Portugal',    'flag_code' => 'pt', 'flag_image' => null],
            (object) ['code' => 'tet', 'name' => 'Tetun',            'native_name' => 'Timor-Leste', 'flag_code' => 'tl', 'flag_image' => null],
        ]);
    }

    $activeLang = $langList->firstWhere('code', $currentLocale) ?? $langList->first();
@endphp

<div class="dropdown lang-switcher-dropdown">
    @if($variant === 'topbar')
        <button class="btn btn-sm btn-lang-topbar dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            @include('public.partials.flag-icon', ['flagCode' => $activeLang->flag_code, 'flagImage' => $activeLang->flag_image ?? null, 'size' => 'sm'])
            <span>{{ $activeLang->name }} ({{ strtoupper($activeLang->code) }})</span>
        </button>
    @elseif($variant === 'mobile')
        <button class="btn btn-sm btn-lang-navbar dropdown-toggle d-inline-flex align-items-center gap-1 px-2 py-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            @include('public.partials.flag-icon', ['flagCode' => $activeLang->flag_code, 'flagImage' => $activeLang->flag_image ?? null, 'size' => 'sm'])
            <span class="fw-bold" style="font-size: 0.75rem;">{{ strtoupper($activeLang->code) }}</span>
        </button>
    @else
        <button class="btn btn-sm btn-lang-navbar dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            @include('public.partials.flag-icon', ['flagCode' => $activeLang->flag_code, 'flagImage' => $activeLang->flag_image ?? null, 'size' => 'sm'])
            <span class="fw-semibold">{{ strtoupper($activeLang->code) }}</span>
        </button>
    @endif

    <ul class="dropdown-menu dropdown-menu-end shadow-lg lang-dropdown-menu">
        <li class="px-3 py-1 border-bottom mb-1">
            <span class="text-uppercase text-muted fw-bold" style="font-size: 0.65rem; letter-spacing: 0.1em;">Select Language</span>
        </li>
        @foreach($langList as $lang)
            <li>
                <a class="dropdown-item d-flex align-items-center justify-content-between gap-3 py-2 {{ $currentLocale === $lang->code ? 'lang-active' : '' }}" href="{{ route('public.lang.switch', $lang->code) }}">
                    <span class="d-inline-flex align-items-center gap-2">
                        @include('public.partials.flag-icon', ['flagCode' => $lang->flag_code, 'flagImage' => $lang->flag_image ?? null, 'size' => 'md'])
                        <span>
                            <span class="d-block lh-sm {{ $currentLocale === $lang->code ? 'fw-bold' : 'fw-medium' }}">{{ $lang->name }}</span>
                            @if(!empty($lang->native_name))
                                <small class="text-muted" style="font-size: 0.68rem;">{{ $lang->native_name }}</small>
                            @endif
                        </span>
                    </span>
                    @if($currentLocale === $lang->code)
                        <i class="bi bi-check-circle-fill text-success small"></i>
                    @else
                        <span class="badge bg-light text-secondary border" style="font-size: 0.65rem;">{{ strtoupper($lang->code) }}</span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
</div>
