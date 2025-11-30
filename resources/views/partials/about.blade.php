<section id="about" class="py-5 my-5 py-md-5 my-md-5 py-lg-5 my-lg-5 py-sm-6 my-sm-6 py-xxl-5 my-xxl-5">
    <div class="container mt-2">
<div class="scroll-reveal text-center"> <!-- ضعنا text-center هنا -->
    <h3 class="fw-bold mb-5 dark-none text-dark">{{ __('about_us.values.title') }}</h3>
    <h3 class="fw-bold mb-5 dark-inline-block text-white">{{ __('about_us.values.title') }}</h3>
    <div class="d-flex justify-content-center flex-wrap gap-2"> 
        @foreach(__('about_us.values.items') as $index => $value)
            <div class="text-center flex-fill" style="max-width: 18%;"> 
                <div class="p-3">
                    <div class="mb-3 mx-auto rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                         style="width: 70px; height: 70px; background: #4A6CF7; font-size: 1.8rem;">
                        {{ $loop->iteration }}
                    </div>
                    <h6 class="fw-bold dark-none text-dark">{{ $value['title'] }}</h6>
                    <h6 class="fw-bold dark-inline-block text-white">{{ $value['title'] }}</h6>
                    <p class="mt-2 small dark-none text-muted">{{ $value['description'] }}</p>
                    <p class="mt-2 small dark-inline-block text-light">{{ $value['description'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="text-center mb-5 scroll-reveal">
    <h2 class="fw-bold mb-3 dark-none text-dark">{{ __('about_us.benefits.title') }}</h2>
    <h2 class="fw-bold mb-3 dark-inline-block text-white">{{ __('about_us.benefits.title') }}</h2>
    <br/>
    <p class="lead mx-auto dark-none text-muted" style="max-width: 700px;">
        {{ __('about_us.benefits.subtitle') }}
    </p>
    <p class="lead mx-auto dark-inline-block text-light" style="max-width: 700px;">
        {{ __('about_us.benefits.subtitle') }}
    </p>
</div>

@php
    $benefits = __('about_us.benefits.items');
    $chunks = array_chunk($benefits, 2); 
@endphp

<div class="row justify-content-center g-5 mb-5">
    @foreach($chunks as $chunk)
        <div class="col-12 col-md-4 scroll-reveal"> 
            <ul class="custom-check-list {{ app()->getLocale() === 'ar' ? 'text-end' : 'text-start' }} mb-0">
                @foreach($chunk as $item)
                    <li class="dark-none text-dark">{{ $item }}</li>
                    <li class="dark-inline-block text-white">{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    @endforeach
</div>


<!-- ==================== آلية عملنا ==================== -->
<div class="scroll-reveal text-center">
    <h2 class="fw-bold mb-3 dark-none text-dark">{{ __('about_us.process.title') }}</h2>
    <h2 class="fw-bold mb-3 dark-inline-block text-white">{{ __('about_us.process.title') }}</h2>

    @php
    $processSteps = [
        ['icon' => 'bi-search', 'title' => __('about_us.process.steps.0.title'), 'description' => __('about_us.process.steps.0.description')],
        ['icon' => 'bi-palette', 'title' => __('about_us.process.steps.1.title'), 'description' => __('about_us.process.steps.1.description')],
        ['icon' => 'bi-code-slash', 'title' => __('about_us.process.steps.2.title'), 'description' => __('about_us.process.steps.2.description')],
        ['icon' => 'bi-rocket-takeoff', 'title' => __('about_us.process.steps.3.title'), 'description' => __('about_us.process.steps.3.description')],
    ];
@endphp

<div class="row g-4 justify-content-center">
    @foreach($processSteps as $step)
        <div class="col-12 col-md-6 col-lg-3 scroll-reveal">
            <div class="feature-card dark-card-bg card h-100 p-4 {{ app()->getLocale() === 'ar' ? 'text-end' : 'text-start' }}">
                
                {{-- العنوان مع الأيقونة --}}
                <h5 class="feature-title dark-none" style="display: flex; align-items: center; margin-bottom: 0.5rem;">
                    <i class="bi {{ $step['icon'] }} feature-icon-light" style="color: #4A6CF7; font-size: 1.8rem; margin-inline-end: 0.75rem;"></i>
                    {{ $step['title'] }}
                </h5>
                <p class="feature-text dark-none text-muted">{{ $step['description'] }}</p>

                <h5 class="feature-title dark-inline-block" style="display: flex; align-items: center; margin-bottom: 0.5rem;">
                    <i class="bi {{ $step['icon'] }} feature-icon-dark" style="color: #5B7BFF; font-size: 1.8rem; margin-inline-end: 0.75rem;"></i>
                    <span class="text-white">{{ $step['title'] }}</span>
                </h5>
                <p class="feature-text dark-inline-block text-light">{{ $step['description'] }}</p>

            </div> 
        </div>
    @endforeach
</div>

</div>



        <!-- ==================== دعوة للعمل ==================== -->
        <div class="text-center mt-5 scroll-reveal">
            <h4 class="fw-bold mb-3 dark-none text-dark">{{ __('about_us.innovation_title') }}</h4>
            <h4 class="fw-bold mb-3 dark-inline-block text-white">{{ __('about_us.innovation_title') }}</h4>
            <p class="mb-4 dark-none text-muted">{{ __('about_us.innovation_text') }}</p><br/>
            <p class="mb-4 dark-inline-block text-light">{{ __('about_us.innovation_text') }}</p><br/>

            <a href="https://wa.me/962790648322" target="_blank"
               class="btn fw-bold px-5 py-3 custom-btn dark-none me-3"
               style="background-color: #4A6CF7; color: white; border-radius: 8px; border: none; font-size: 1.1rem;">
                {{ __('about_us.start_journey') }}
            </a>
            <a href="https://wa.me/962790648322" target="_blank"
               class="btn fw-bold px-5 py-3 custom-btn dark-inline-block"
               style="background-color: #5B7BFF; color: white; border-radius: 8px; border: 1px solid #6C8AFF; font-size: 1.1rem;">
                {{ __('about_us.start_journey') }}
            </a>
        </div>
    </div>
</section>