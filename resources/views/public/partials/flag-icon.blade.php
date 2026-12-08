@php
    $size = $size ?? 'sm';
    $w = $size === 'md' ? 22 : 20;
    $h = $size === 'md' ? 15 : 14;
    $flagImage = $flagImage ?? null;

    if (empty($flagCode)) {
        $loc = $locale ?? app()->getLocale();
        $map = ['en' => 'gb', 'id' => 'id', 'pt' => 'pt', 'tet' => 'tl'];
        $flagCode = $map[$loc] ?? $loc;
    }
    $f = strtolower($flagCode);
@endphp

@if(!empty($flagImage))
    <img src="{{ $flagImage }}" alt="{{ strtoupper($f) }}" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" style="object-fit: cover;">
@elseif($f === 'id')
    {{-- Indonesia --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="24" height="8" fill="#CE1126"/>
        <rect y="8" width="24" height="8" fill="#FFFFFF"/>
    </svg>
@elseif($f === 'pt')
    {{-- Portugal --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="9.6" height="16" fill="#006600"/>
        <rect x="9.6" width="14.4" height="16" fill="#FF0000"/>
        <circle cx="9.6" cy="8" r="3.2" fill="#FFCC00"/>
        <rect x="8.1" y="6.4" width="3" height="3.2" rx="0.8" fill="#FF0000" stroke="#FFFFFF" stroke-width="0.6"/>
        <rect x="8.9" y="7.2" width="1.4" height="1.6" fill="#FFFFFF"/>
    </svg>
@elseif($f === 'tl' || $f === 'tet')
    {{-- Timor-Leste --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="24" height="16" fill="#DC241F"/>
        <polygon points="0,0 12,8 0,16" fill="#FFC726"/>
        <polygon points="0,0 8.5,8 0,16" fill="#000000"/>
        <polygon points="3.3,5.5 3.9,7.1 5.6,7.1 4.2,8.1 4.7,9.7 3.3,8.7 1.9,9.7 2.4,8.1 1.0,7.1 2.7,7.1" fill="#FFFFFF" transform="rotate(-24 3.3 8)"/>
    </svg>
@elseif($f === 'us')
    {{-- United States --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="24" height="16" fill="#FFFFFF"/>
        <rect y="0" width="24" height="1.3" fill="#B22234"/>
        <rect y="2.5" width="24" height="1.3" fill="#B22234"/>
        <rect y="5" width="24" height="1.3" fill="#B22234"/>
        <rect y="7.5" width="24" height="1.3" fill="#B22234"/>
        <rect y="10" width="24" height="1.3" fill="#B22234"/>
        <rect y="12.5" width="24" height="1.3" fill="#B22234"/>
        <rect y="14.8" width="24" height="1.2" fill="#B22234"/>
        <rect width="10.5" height="8.8" fill="#3C3B6E"/>
    </svg>
@elseif($f === 'fr')
    {{-- France --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="8" height="16" fill="#002395"/>
        <rect x="8" width="8" height="16" fill="#FFFFFF"/>
        <rect x="16" width="8" height="16" fill="#ED2939"/>
    </svg>
@elseif($f === 'de')
    {{-- Germany --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="24" height="5.33" fill="#000000"/>
        <rect y="5.33" width="24" height="5.33" fill="#DD0000"/>
        <rect y="10.66" width="24" height="5.34" fill="#FFCE00"/>
    </svg>
@elseif($f === 'es')
    {{-- Spain --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="24" height="4" fill="#AA151B"/>
        <rect y="4" width="24" height="8" fill="#F1BF00"/>
        <rect y="12" width="24" height="4" fill="#AA151B"/>
    </svg>
@elseif($f === 'nl')
    {{-- Netherlands --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="24" height="5.33" fill="#AE1C28"/>
        <rect y="5.33" width="24" height="5.33" fill="#FFFFFF"/>
        <rect y="10.66" width="24" height="5.34" fill="#21468B"/>
    </svg>
@elseif($f === 'it')
    {{-- Italy --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="8" height="16" fill="#009246"/>
        <rect x="8" width="8" height="16" fill="#FFFFFF"/>
        <rect x="16" width="8" height="16" fill="#CE2B37"/>
    </svg>
@elseif($f === 'br')
    {{-- Brazil --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="24" height="16" fill="#009B3A"/>
        <polygon points="12,2 21,8 12,14 3,8" fill="#FEDF00"/>
        <circle cx="12" cy="8" r="3.2" fill="#002776"/>
    </svg>
@elseif($f === 'cn')
    {{-- China --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="24" height="16" fill="#DE2910"/>
        <polygon points="5,2.5 5.6,4.3 7.5,4.3 6,5.4 6.5,7.2 5,6.1 3.5,7.2 4,5.4 2.5,4.3 4.4,4.3" fill="#FFDE00"/>
    </svg>
@elseif($f === 'jp')
    {{-- Japan --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="24" height="16" fill="#FFFFFF"/>
        <circle cx="12" cy="8" r="4.5" fill="#BC002D"/>
    </svg>
@elseif($f === 'kr')
    {{-- South Korea --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="24" height="16" fill="#FFFFFF"/>
        <circle cx="12" cy="8" r="4" fill="#CD2E3A"/>
        <path d="M8,8 A4,4 0 0,0 16,8 A2,2 0 0,0 12,8 A2,2 0 0,1 8,8 Z" fill="#0047A0"/>
    </svg>
@elseif($f === 'sg')
    {{-- Singapore --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="24" height="8" fill="#EF3340"/>
        <rect y="8" width="24" height="8" fill="#FFFFFF"/>
        <circle cx="5.5" cy="4" r="2.6" fill="#FFFFFF"/>
        <circle cx="6.5" cy="4" r="2.2" fill="#EF3340"/>
    </svg>
@elseif($f === 'my')
    {{-- Malaysia --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="24" height="16" fill="#FFFFFF"/>
        <rect y="0" width="24" height="1.5" fill="#CC0001"/>
        <rect y="3" width="24" height="1.5" fill="#CC0001"/>
        <rect y="6" width="24" height="1.5" fill="#CC0001"/>
        <rect y="9" width="24" height="1.5" fill="#CC0001"/>
        <rect y="12" width="24" height="1.5" fill="#CC0001"/>
        <rect y="14.5" width="24" height="1.5" fill="#CC0001"/>
        <rect width="11" height="9" fill="#010066"/>
        <circle cx="5.2" cy="4.5" r="2.6" fill="#FFCC00"/>
        <circle cx="6.2" cy="4.5" r="2.2" fill="#010066"/>
    </svg>
@elseif($f === 'au')
    {{-- Australia --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="24" height="16" fill="#00008B"/>
        <path d="M0,0 L12,8 M12,0 L0,8" stroke="#FFFFFF" stroke-width="1.8"/>
        <path d="M6,0 L6,8 M0,4 L12,4" stroke="#FFFFFF" stroke-width="2.5"/>
        <path d="M6,0 L6,8 M0,4 L12,4" stroke="#FF0000" stroke-width="1.4"/>
        <circle cx="18" cy="5" r="1" fill="#FFFFFF"/>
        <circle cx="16" cy="11" r="1" fill="#FFFFFF"/>
        <circle cx="20" cy="10" r="1" fill="#FFFFFF"/>
    </svg>
@else
    {{-- United Kingdom (GB / Default) --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 16" width="{{ $w }}" height="{{ $h }}" class="lang-flag-svg" aria-hidden="true">
        <rect width="24" height="16" fill="#012169"/>
        <path d="M0,0 L24,16 M24,0 L0,16" stroke="#FFFFFF" stroke-width="3.2"/>
        <path d="M0,0 L24,16 M24,0 L0,16" stroke="#C8102E" stroke-width="1.6"/>
        <path d="M12,0 L12,16 M0,8 L24,8" stroke="#FFFFFF" stroke-width="5"/>
        <path d="M12,0 L12,16 M0,8 L24,8" stroke="#C8102E" stroke-width="2.8"/>
    </svg>
@endif
