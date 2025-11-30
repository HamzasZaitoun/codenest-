<header id="header" class="navbar navbar-expand-lg navbar-light bg-transparent py-3 sticky-navbar">
    <div class="container d-flex justify-content-between align-items-center" dir="{{ config('app.locale') === 'ar' ? 'rtl' : 'ltr' }}">

        <a href="{{ LaravelLocalization::localizeUrl(route('home')) }}"
            class="d-flex align-items-center mb-0 text-{{ config('app.locale') === 'ar' ? 'end' : 'start' }} text-decoration-none" style="margin-inline-start: -30px;">
            <img src="{{ asset('images/logo.png') }}" alt="Light Logo" class="img-fluid dark-none" height="100" width="100">
            <img src="{{ asset('images/logo-2.png') }}" alt="Dark Logo" class="img-fluid dark-inline-block" height="100" width="100">
            <span class="dark-none text-dark fw-bold fs-5" style="margin-inline-start: -12px;">Codenest</span>
            <span class="dark-inline-block text-white fw-bold fs-5" style="margin-inline-start: -12px;">Codenest</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse flex-grow-1" id="navbarNav">
            
            <ul class="navbar-nav mx-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link {{ Route::is('home') ? 'text-primary' : '' }}" href="{{ LaravelLocalization::localizeUrl(route('home')) }}#hero-1">{{ __('nav.home') }}</a></li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'text-primary' : '' }}" href="{{ LaravelLocalization::localizeUrl(route('pages.aboutUs')) }}#about-1">{{ __('nav.about') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'text-primary' : '' }}" href="{{ LaravelLocalization::localizeUrl(route('pages.features')) }}#features-1">{{ __('nav.services') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'text-primary' : '' }}" href="{{ LaravelLocalization::localizeUrl(route('pages.ourWork')) }}#ourwork-1">{{ __('nav.ourwork') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'text-primary' : '' }}" href="{{ LaravelLocalization::localizeUrl(route('pages.contact')) }}#contact-1">{{ __('nav.contact') }}</a>
                </li>
            </ul>

            <ul class="navbar-nav align-items-lg-center">
                
                <li class="nav-item">
                    @php
                        $currentLocale = app()->getLocale();
                        $supportedLocales = LaravelLocalization::getSupportedLocales();
                        $otherLocaleCode = null;
                        
                        foreach ($supportedLocales as $localeCode => $properties) {
                            if ($localeCode !== $currentLocale) {
                                $otherLocaleCode = $localeCode;
                                break;
                            }
                        }
                    @endphp             
                    @if ($otherLocaleCode)
                        <a href="{{ LaravelLocalization::getLocalizedURL($otherLocaleCode, null, [], true) }}" 
                        class="nav-link locale-switch me-3"
                        title="{{ __('Switch to') }} {{ $supportedLocales[$otherLocaleCode]['native'] }}">
                            <i class="bi bi-globe" style="font-size: 1.4rem;"></i>
                            <span>{{ strtoupper($otherLocaleCode) }}</span>
                        </a>
                    @else
                        <span class="nav-link locale-switch me-3">
                            <i class="bi bi-globe" style="font-size: 1.4rem;"></i>
                            <span>{{ strtoupper($currentLocale) }}</span>
                        </span>
                    @endif
                </li>


                <li class="nav-item ms-lg-3 me-lg-2">
                    <button id="darkModeToggle" class="btn btn-outline-secondary border-0 d-flex align-items-center" style="font-size: 1.4rem;">
                        <i class="bi bi-moon"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</header>