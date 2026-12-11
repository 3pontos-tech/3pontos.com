{{-- Main site navbar, the same as the home page's. Rendered by View\Components\Navbar. --}}
@if ($fontUrl)
    <link rel="stylesheet" href="{{ $fontUrl }}" />
@endif

<link rel="stylesheet" href="{{ asset('services-page/css/navbar.css') }}" />
<script type="module" src="{{ asset('services-page/js/navbar.js') }}"></script>

<header class="site-navbar">
    <button
        type="button"
        class="site-navbar__toggle"
        aria-label="Abrir menu"
        aria-expanded="false"
        aria-controls="site-navbar-drawer"
    >
        {{ svg('heroicon-o-bars-3', 'site-navbar__open-icon', ['aria-hidden' => 'true']) }}
        {{ svg('heroicon-o-x-mark', 'site-navbar__close-icon', ['aria-hidden' => 'true']) }}
    </button>
    <a href="{{ url('/') }}" class="site-navbar__logo">
        <img src="{{ asset('images/3pontos/logo.svg') }}" alt="3 Pontos" width="134" height="30" />
    </a>
    <nav class="site-navbar__links" aria-label="Principal">
        @include('services::components.navbar.links')
    </nav>
    <a href="{{ $githubUrl }}" class="site-navbar__github" target="_blank" rel="noopener noreferrer">
        Github {{ svg('heroicon-s-arrow-top-right-on-square', '', ['aria-hidden' => 'true']) }}
    </a>
</header>

<div class="site-navbar__overlay"></div>
<aside id="site-navbar-drawer" class="site-navbar__drawer" aria-label="Menu" inert>
    <div class="site-navbar__drawer-header">
        <a href="{{ url('/') }}" class="site-navbar__logo">
            <img src="{{ asset('images/3pontos/logo.svg') }}" alt="3 Pontos" width="134" height="30" />
        </a>
    </div>
    <nav class="site-navbar__drawer-nav" aria-label="Principal">
        @include('services::components.navbar.links')
        <a href="{{ $githubUrl }}" class="site-navbar__github" target="_blank" rel="noopener noreferrer">
            Github {{ svg('heroicon-s-arrow-top-right-on-square', '', ['aria-hidden' => 'true']) }}
        </a>
    </nav>
</aside>
