@php
    $seoPage = request()->route()->getName();
    $seoTitle = __("seo.$seoPage.title");
    $seoDescription = __("seo.$seoPage.description");
    $canonicalUrl = route($seoPage, ['lang' => app()->getLocale()]);
    $ogImage = asset('images/og-harmonie.jpg');
@endphp
<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}">
<link rel="canonical" href="{{ $canonicalUrl }}">
@foreach (['de', 'en', 'es', 'it'] as $locale)
    <link rel="alternate" hreflang="{{ $locale }}" href="{{ route($seoPage, ['lang' => $locale]) }}">
@endforeach
<meta property="og:type" content="website">
<meta property="og:site_name" content="Harmonie">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $ogImage }}">
@if ($seoPage === 'location')
    @php
        $localBusiness = [
            '@context' => 'https://schema.org',
            '@type' => 'BeautySalon',
            'name' => 'Harmonie',
            'url' => route('home'),
            'image' => $ogImage,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Bleicherweg 64a',
                'postalCode' => '8002',
                'addressLocality' => 'Zürich',
                'addressCountry' => 'CH',
            ],
        ];
    @endphp
    <script type="application/ld+json">@json($localBusiness)</script>
@endif
