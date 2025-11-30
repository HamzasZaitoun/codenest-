<footer class="bg-white mt-5 py-5 footer-svg-container" style="position: relative; overflow: hidden;">
    <div class="container" style="position: relative; z-index: 1;" dir="{{ config('app.locale') === 'ar' ? 'rtl' : 'ltr' }}">
        <div class="row text-{{ config('app.locale') === 'ar' ? 'end' : 'start' }}">

            <div class="col-lg-4 mb-4">
                <a href="{{ LaravelLocalization::localizeUrl(route('home')) }}"
                    class="d-flex align-items-center mb-3 text-{{ config('app.locale') === 'ar' ? 'end' : 'start' }}"
                    style="text-decoration: none;margin-inline-start: -30px;">


                    <img src="{{ asset('images/logo.png') }}"
                        alt="Light Logo"
                        class="img-fluid dark-none"
                        height="100" width="100">

                    <img src="{{ asset('images/logo-2.png') }}"
                        alt="Dark Logo"
                        class="img-fluid dark-inline-block"
                        height="100" width="100">


                    <span class="dark-none text-dark fw-bold fs-5" style="margin-inline-start: -12px">
                        Codenest
                    </span>


                    <span class="dark-inline-block text-white fw-bold fs-5" style="margin-inline-start: -12px">
                        Codenest
                    </span>
                </a>
                <p class="text-body mb-3">{{ __('footer.tagline') }}</p>

                <div class="d-flex gap-3 {{ config('app.locale') === 'ar' ? 'justify-content-end flex-row-reverse' : '' }}">
                    <a href="https://www.facebook.com/people/Codenest/61582992675926/" class="social-icon" aria-label="Facebook" target="_blank"><i class="lni lni-facebook-filled"></i></a>
                    <a href="https://instagram.com/codenestjo" class="social-icon" aria-label="Instagram" target="_blank"><i class="lni lni-instagram"></i></a>
                    <a href="https://wa.me/962790648322" class="social-icon" aria-label="WhatsApp" target="_blank"><i class="lni lni-whatsapp"></i></a>
                    <!-- <a href="#" class="social-icon" aria-label="LinkedIn"><i class="lni lni-linkedin-original"></i></a> -->
                    <a href="mailto:info@codenestjo.com" class="social-icon" aria-label="Email" target="_blank"><i class="lni lni-envelope"></i></a>
                </div>

            </div>

            <div class="col-6 col-lg-2 mb-4">
                <h5 class="fw-bold mb-3">{{ __('footer.links') }}</h5>
                <ul class="list-unstyled" style="{{ config('app.locale') === 'ar' ? 'padding-right: 0; margin-right: 0; text-align: right;' : '' }}">
                    <li><a href="{{ LaravelLocalization::localizeUrl(route('home')) }}" class="text-body text-decoration-none">{{ __('nav.home') }}</a></li>
                    <li><a href="{{ LaravelLocalization::localizeUrl(route('home')) }}#about-1" class="text-body text-decoration-none">{{ __('nav.about') }}</a></li>
                    <li><a href="{{ LaravelLocalization::localizeUrl(route('home')) }}#features-1" class="text-body text-decoration-none">{{ __('nav.services') }}</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2 mb-4">
                <h5 class="fw-bold mb-3">{{ __('footer.support') }}</h5>
                <ul class="list-unstyled" style="{{ config('app.locale') === 'ar' ? 'padding-right: 0; margin-right: 0; text-align: right;' : '' }}">
                    <li><a href="{{ LaravelLocalization::localizeUrl(route('home')) }}" class="text-body text-decoration-none">{{ __('footer.faq') }}</a></li>
                    <li><a href="{{ LaravelLocalization::localizeUrl(route('home')) }}#contact-1" class="text-body text-decoration-none">{{ __('footer.support_link') }}</a></li>
                    <!-- <li><a href="{{ LaravelLocalization::localizeUrl(route('about')) }}" class="text-body text-decoration-none">{{ __('nav.about') }}</a></li> -->
                </ul>
            </div>

            <div class="col-lg-4 mb-4 ms-auto">
                <h5 class="fw-bold mb-3">{{ __('footer.subscribe_title') }}</h5>
                <p class="text-body mb-3" style="max-width:250px;">{{ __('footer.subscribe_desc') }}</p>
                <div id="footer-newsletter-alert" class="custom-alert hide mt-2 w-75"></div>
                <form id="footerNewsletterForm">
                    @csrf
                    <div class="input-group mb-3 w-75">
                        <input type="email" id="footer-email" name="email" class="form-control border-1"
                            placeholder="{{ __('footer.email_placeholder') }}" required
                            style="border-color: #cccccc !important; border-radius:0;">
                        <button class="btn" type="submit" id="button-addon2"
                            style="border-radius:0; background-color:#4A6CF7; color:white; box-shadow:none;"
                            onmouseover="this.style.backgroundColor='#4A6CF7'; this.style.color='white';"
                            onmouseout="this.style.backgroundColor='#4A6CF7'; this.style.color='white';">
                            {{ __('footer.subscribe_btn') }}
                        </button>
                    </div>
                </form>

            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const form = document.getElementById('footerNewsletterForm');
                    const alertBox = document.getElementById('footer-newsletter-alert');
                    const locale = "{{ App::getLocale() }}";

                    form.addEventListener('submit', function(e) {
                        e.preventDefault();

                        const formData = new FormData();
                        formData.append('email', document.getElementById('footer-email').value);

                        alertBox.classList.add('hide');
                        alertBox.classList.remove('error');

                        fetch("{{ route('footer.newsletter.subscribe') }}", {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json',
                                },
                                body: formData
                            })
                            .then(response => {
                                if (!response.ok) {
                                    return response.json().then(err => {
                                        throw err;
                                    });
                                }
                                return response.json();
                            })
                            .then(data => {
                                if (data.success) {
                                    alertBox.classList.remove('hide');
                                    alertBox.textContent = data.message;
                                    form.reset();
                                    setTimeout(() => alertBox.classList.add('hide'), 4000);
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);

                                let errorMsg = locale === 'ar' ?
                                    'حدث خطأ أثناء الاشتراك. حاول مرة أخرى.' :
                                    'An error occurred. Please try again.';

                                if (error.errors) {
                                    errorMsg = Object.values(error.errors).flat().join(' ');
                                }

                                alertBox.classList.remove('hide');
                                alertBox.classList.add('error');
                                alertBox.textContent = errorMsg;
                                setTimeout(() => alertBox.classList.add('hide'), 4000);
                            });
                    });
                });
            </script>

            <style>
                .custom-alert {
                    background: #0d6efd;
                    color: white;
                    padding: 10px 15px;
                    font-weight: 500;
                    border-radius: 0;
                    transition: all 0.5s ease;
                    overflow: hidden;
                    font-size: 0.8rem;
                }

                .custom-alert.hide {
                    opacity: 0;
                    height: 0;
                    padding: 0;
                    margin: 0;
                }

                .custom-alert.error {
                    background: #dc3545;
                }
            </style>


        </div>

        <hr class="my-4">
        <div class="text-center">
            <span class="mb-0 text-body">
                {{ __('footer.copyright', ['year' => date('Y')]) }}
            </span>
        </div>
    </div>
</footer>