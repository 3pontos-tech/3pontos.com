<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}" />
<meta name="robots" content="index, follow" />
<meta name="theme-color" content="#09090a" />
<link rel="canonical" href="{{ $canonicalUrl }}" />
<meta property="og:type" content="website" />
<meta property="og:locale" content="pt_BR" />
<meta property="og:site_name" content="3 Pontos" />
<meta property="og:title" content="{{ $title }}" />
<meta property="og:description" content="{{ $description }}" />
<meta property="og:url" content="{{ $canonicalUrl }}" />
<meta property="og:image" content="{{ asset('images/seo.png') }}" />
<meta name="twitter:card" content="summary_large_image" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link
    href="https://fonts.googleapis.com/css2?family=Tektur:wght@400;500;600&amp;family=Manrope:wght@400;500;600;700&amp;display=swap"
    rel="stylesheet"
/>
<link rel="stylesheet" href="{{ asset('services-page/css/web.css') }}" media="(min-width: 981px)" />
<link rel="stylesheet" href="{{ asset('services-page/css/mobile.css') }}" media="(max-width: 980px)" />
<script type="module" src="{{ asset('services-page/js/main.js') }}"></script>
@foreach (['runtime', 'router', 'shared', 'web', 'mobile'] as $module)
    <link rel="modulepreload" href="{{ asset("services-page/js/{$module}.js") }}" />
@endforeach

<style>
    html {
        background: #09090a;
    }
    body {
        margin: 0;
        background: #09090a;
    }
</style>
