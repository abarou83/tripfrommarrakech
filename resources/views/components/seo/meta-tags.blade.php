@props([
    'title' => config('app.name', 'Tourify'),
    'description' => 'Réservez vos tours et excursions en toute simplicité',
    'keywords' => 'tours, excursions, réservation, voyages, aventures',
    'canonical' => url()->current(),
    'ogImage' => asset('images/og-default.jpg'),
    'focusKeyword' => null,
])

{{-- Basic Meta Tags --}}
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
@if($keywords)
    <meta name="keywords" content="{{ $keywords }}">
@endif

{{-- Canonical URL --}}
<link rel="canonical" href="{{ $canonical }}">

{{-- Open Graph / Facebook --}}
<meta property="og:type" content="website">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:site_name" content="{{ config('app.name', 'Tourify') }}">

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:url" content="{{ $canonical }}">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $ogImage }}">

{{-- Robots --}}
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">

{{-- Additional SEO Tags --}}
<meta name="author" content="Tourify">
<meta name="language" content="fr">
<meta http-equiv="content-language" content="fr">




