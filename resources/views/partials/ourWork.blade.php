<section id="ourwork" class="py-5 my-5 py-md-5 my-md-5 py-lg-5 my-lg-5 py-sm-6 my-sm-6 py-xxl-5 my-xxl-5 py-xxs-7 my-xxs-7">
    <div class="container text-center mt-2">
        <div>
            <div class="mb-5 scroll-reveal">
                <h2 class="fw-bold mb-3 dark-none text-dark">{{ __('ourwork.title') }}</h2>
                <h2 class="fw-bold mb-3 dark-inline-block text-white">{{ __('ourwork.title') }}</h2>
                <br/>
                <p class="lead mx-auto dark-none text-muted" style="max-width: 650px;">{{ __('ourwork.description') }}</p>
                <p class="lead mx-auto dark-inline-block text-light" style="max-width: 650px;">{{ __('ourwork.description') }}</p>
            </div>

            @php
                $systems = [
                    ['icon' => 'bi-controller',        'title_key' => 'ourwork.system_gaming',       'text_key' => 'ourwork.system_gaming_desc'],
                    ['icon' => 'bi-building',          'title_key' => 'ourwork.system_rooms',        'text_key' => 'ourwork.system_rooms_desc'],
                    ['icon' => 'bi-person-lines-fill', 'title_key' => 'ourwork.system_student_api', 'text_key' => 'ourwork.system_student_api_desc'],
                ];
            @endphp
            <div class="row g-4 justify-content-center">
                @foreach($systems as $item)
                    <div class="col-12 col-md-6 col-lg-4 {{ app()->getLocale() === 'ar' ? 'text-end' : 'text-start' }} scroll-reveal">

                        <!-- Light Mode -->
                        <h5 class="feature-title dark-none" style="display: flex; align-items: center; margin-bottom: 0.5rem;">
                            <i class="bi {{ $item['icon'] }}" style="color:#4A6CF7;font-size:1.8rem;margin-inline-end:.75rem;"></i>
                            {{ __($item['title_key']) }}
                        </h5>
                        <p class="feature-text dark-none text-muted">{{ __($item['text_key']) }}</p>

                        <!-- Dark Mode -->
                        <h5 class="feature-title dark-inline-block" style="display:flex;align-items:center;margin-bottom:.5rem;">
                            <i class="bi {{ $item['icon'] }}" style="color:#5B7BFF;font-size:1.8rem;margin-inline-end:.75rem;"></i>
                            <span class="text-white">{{ __($item['title_key']) }}</span>
                        </h5>
                        <p class="feature-text dark-inline-block text-light">{{ __($item['text_key']) }}</p>

                    </div>
                @endforeach
            </div>
        </div>
    <div class="scroll-reveal hidden-start">
            <div class="my-5">
                <h3 class="fw-bold dark-none text-dark">{{ __('ourwork.coming_soon') }}</h3>
                <h3 class="fw-bold dark-inline-block text-white">{{ __('ourwork.coming_soon') }}</h3>
            </div>  
            @php
                $comingSoon = [
                    ['icon' => 'bi-people',            'title_key' => 'ourwork.coming_hr'],
                    ['icon' => 'bi-box-seam',          'title_key' => 'ourwork.coming_inventory'],
                    ['icon' => 'bi-mortarboard',       'title_key' => 'ourwork.coming_university'],
                ];
            @endphp
            <div class="row g-4 justify-content-center">
            @foreach($comingSoon as $item)
                <div class="col-12 col-md-6 col-lg-4 {{ app()->getLocale() === 'ar' ? 'text-end' : 'text-start' }}">

                    <!-- Light -->
                    <h5 class="feature-title dark-none" style="display:flex;align-items:center;margin-bottom:.5rem;">
                        <i class="bi {{ $item['icon'] }}" style="color:#4A6CF7;font-size:1.8rem;margin-inline-end:.75rem;"></i>
                        {{ __($item['title_key']) }}
                    </h5>

                    <p class="feature-text dark-none text-muted mt-3">
                        <span class="badge fw-bold px-4 py-2 rounded-0"
                              style="background-color:#4A6CF7;color:white;font-size:.9rem;">
                            {{ __('ourwork.soon') }}
                        </span>
                    </p>

                    <h5 class="feature-title dark-inline-block" style="display:flex;align-items:center;margin-bottom:.5rem;">
                        <i class="bi {{ $item['icon'] }}" style="color:#5B7BFF;font-size:1.8rem;margin-inline-end:.75rem;"></i>
                        <span class="text-white">{{ __($item['title_key']) }}</span>
                    </h5>
                    <p class="feature-text dark-inline-block text-light mt-3"></p>

                </div>
            @endforeach
        </div>
        </div>
    </div>
</section>
