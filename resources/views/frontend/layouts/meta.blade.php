<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
@php
    $pageTitle = $metaTitle ?? ($site['meta_title'] ?? 'Zillur Rahman');
    $pageDescription = $metaDescription ?? ($site['meta_description'] ?? '');
    $pageUrl = $canonical ?? url()->current();
    $pageImage = $metaImage ?? asset('assets/frontend/images/me.png');
@endphp
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDescription }}">
<meta name="robots" content="{{ ($editing ?? false) ? 'noindex, nofollow' : 'index, follow' }}">
<link rel="canonical" href="{{ $pageUrl }}">
<link rel="icon" type="image/png" href="{{ asset('assets/frontend/images/me.png') }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:image" content="{{ $pageImage }}">
<meta property="og:url" content="{{ $pageUrl }}">
<meta property="og:type" content="{{ $ogType ?? 'website' }}">
<meta property="og:locale" content="en_US">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">
<meta name="twitter:image" content="{{ $pageImage }}">
<meta name="google-site-verification" content="IhQHAh6utxlU6PHcg7G5RyikFjDTBvZGU8QG--xFmaU">
@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => trim(($site['first_name'] ?? 'Zillur').' '.($site['last_name'] ?? 'Rahman')),
        'jobTitle' => $site['role'] ?? 'Software engineer',
        'email' => $site['email'] ?? null,
        'url' => url('/'),
        'image' => asset('assets/frontend/images/me.png'),
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Dhaka',
            'addressCountry' => 'BD',
        ],
        'sameAs' => array_values(array_filter([
            $site['linkedin_url'] ?? null,
            $site['github_url'] ?? null,
        ])),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@stack('meta')
