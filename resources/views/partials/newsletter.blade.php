<div class="shadow p-5 rounded-0 bg-white dark:bg-gray-dark mt-5">
    <div class="mb-4">
        <h5 class="fw-bold mb-2 fs-5 dark-none text-dark">
            {{ __('newsletter.heading') }}
        </h5>
        <h5 class="fw-bold mb-2 fs-5 dark-inline-block text-white">
            {{ __('newsletter.heading') }}
        </h5>
        <br/>
        <p class="mx-auto mb-3 fs-7 dark-none text-dark" style="max-width:600px; color:#cccccc;">
            {{ __('newsletter.description') }}
        </p>
        <p class="mx-auto mb-3 fs-7 dark-inline-block text-white" style="max-width:600px;">
            {{ __('newsletter.description') }}
        </p>
    </div>

    <div class="row g-3">
        @php
            // تم تحديث المصفوفة لتستخدم أيقونات Line Icons والألوان المناسبة
            $socialLinks = [
                [
                    'icon' => 'lni lni-whatsapp', // Line Icons
                    'text' => '00962790648322', 
                    'href' => 'https://wa.me/962790648322',
                    'color' => '#25D366'
                ],
                [
                    'icon' => 'lni lni-instagram', // Line Icons
                    'text' => 'codenestjo', 
                    'href' => 'https://instagram.com/codenestjo',
                    'color' => '#E1306C'
                ],
                [
                    'icon' => 'lni lni-facebook-filled', // Line Icons
                    'text' => 'Codenest', 
                    'href' => 'https://www.facebook.com/people/Codenest/61582992675926/',
                    'color' => '#1877F2'
                ],
                [
                    'icon' => 'lni lni-envelope', // Line Icons
                    'text' => 'info@codenestjo.com', 
                    'href' => 'mailto:info@codenestjo.com,support@codenestjo.com',
                    'color' => '#F4B400' 
                ],
            ];
        @endphp

        @foreach ($socialLinks as $link)
            <div class="col-12 d-flex">
                <a href="{{ $link['href'] }}" target="_blank" 
                   class="social-link-item w-100 text-decoration-none p-3 text-dark dark:text-white transition"
                   style="background-color: rgba(20, 20, 20, 0.03); max-width: 450px; border-radius: 18px;">
                    
                    <div class="d-flex gap-2">
                        <i class="{{ $link['icon'] }} fs-5" style="color: {{ $link['color'] }};"></i>

                        <span class="small fw-semibold text-truncate dark-none text-dark">{{ $link['text'] }}</span>
                        <span class="small fw-semibold text-truncate dark-inline-block text-white">{{ $link['text'] }}</span>
                    </div>
                </a>
            </div>
        @endforeach

    </div>
    </div>

<style>
.social-link-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.08);
}

body.dark .social-link-item {
    background-color: rgba(255, 255, 255, 0.05) !important;
}

body.dark .social-link-item:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
</style>