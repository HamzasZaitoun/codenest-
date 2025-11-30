<section id="features" class="py-5 my-5">
    <div class="container text-center mt-2">

        <div class="mb-5 scroll-reveal">
            <h2 class="fw-bold mb-3 dark-none text-dark">{{ __('features.main_title') }}</h2>
            <h2 class="fw-bold mb-3 dark-inline-block text-white">{{ __('features.main_title') }}</h2><br/>
            <p class="lead mx-auto dark-none text-muted" style="max-width: 600px;">{{ __('features.main_description') }}</p>
            <p class="lead mx-auto dark-inline-block text-light" style="max-width: 600px;">{{ __('features.main_description') }}</p>
        </div>

        <div class="row g-4 justify-content-center">
            @php
                $features = [
                    ['icon' => 'bi-phone', 'title_key' => 'features.responsive_title', 'text_key' => 'features.responsive_text'],
                    ['icon' => 'bi-clock', 'title_key' => 'features.fast_delivery_title', 'text_key' => 'features.fast_delivery_text'],
                    ['icon' => 'bi-palette', 'title_key' => 'features.custom_designs_title', 'text_key' => 'features.custom_designs_text'],
                    ['icon' => 'bi-search', 'title_key' => 'features.seo_title', 'text_key' => 'features.seo_text'],
                    ['icon' => 'bi-code', 'title_key' => 'features.scalable_title', 'text_key' => 'features.scalable_text'],
                    ['icon' => 'bi-server', 'title_key' => 'features.hosting_title', 'text_key' => 'features.hosting_text'],
                ];
            @endphp

            @foreach($features as $feature)
                <div class="col-12 col-md-6 col-lg-4 scroll-reveal">
                    {{-- بطاقة الميزة --}}
                    <div class="feature-card dark-card-bg card h-100 p-4 {{ app()->getLocale() === 'ar' ? 'text-end' : 'text-start' }}">
                        <h5 class="feature-title dark-none" style="display: flex; align-items: center; margin-bottom: 0.5rem;">
                            <i class="bi {{ $feature['icon'] }} feature-icon-light" style="color: #4A6CF7; font-size: 1.8rem; margin-inline-end: 0.75rem;"></i>
                            {{ __($feature['title_key']) }}
                        </h5>
                        <p class="feature-text dark-none text-muted">{{ __($feature['text_key']) }}</p>

                        <h5 class="feature-title dark-inline-block" style="display: flex; align-items: center; margin-bottom: 0.5rem;">
                            <i class="bi {{ $feature['icon'] }} feature-icon-dark" style="color: #5B7BFF; font-size: 1.8rem; margin-inline-end: 0.75rem;"></i>
                            <span class="text-white">{{ __($feature['title_key']) }}</span>
                        </h5>
                        <p class="feature-text dark-inline-block text-light">{{ __($feature['text_key']) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        <!-- <div class="mt-5 mb-5 scroll-reveal">
            <h2 class="fw-bold mb-3 dark-none text-dark">{{ __('features.subtitle') }}</h2>
            <h2 class="fw-bold mb-3 dark-inline-block text-white">{{ __('features.subtitle') }}</h2><br/>
            <p class="lead mx-auto dark-none text-muted" style="max-width: 600px;">{{ __('features.description') }}</p>
            <p class="lead mx-auto dark-inline-block text-light" style="max-width: 600px;">{{ __('features.description') }}</p>
        </div> -->

        <!-- <div class="row g-4 justify-content-center">
            @php
                $freeServices = [
                    [
                        'title'     => 'free_services.card_1_title',
                        'desc'      => 'free_services.card_1_desc',
                        'url'       => 'https://carti.codenestjo.com/',
                        'img_light' => asset('images/Carti.png'),
                        'img_dark'  => asset('images/Carti.png'),
                    ],
                ];
            @endphp

            @foreach($freeServices as $service)
                <div class="col-12 col-md-6 col-lg-4 scroll-reveal">
                    <a href="{{ $service['url'] }}" target="_blank" class="text-decoration-none d-block h-100">
                        <div class="free-card position-relative overflow-hidden rounded-4 shadow-lg h-100">
                            <img src="{{ $service['img_light'] }}" 
                                 alt="Service Image"
                                 class="free-card-img">
                            <div class="overlay">
                                <h5 class="fw-bold fs-4">{{ __($service['title']) }}</h5>
                                <p class="text-white mb-3" style="font-size: 1.15rem; line-height: 1.8;">
                                    {{ __($service['desc']) }}
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div> -->
    </div>
</section>