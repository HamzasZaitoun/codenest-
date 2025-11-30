<section id="contact" class="py-5 my-5 py-md-5 my-md-5 py-lg-5 my-lg-5 py-sm-6 my-sm-6 py-xxl-5 my-xxl-5 py-xxs-7 my-xxs-7">
    <div class="container">
        <div class="row">

            {{-- Contact Form --}}
            <div class="col-12 col-lg-8">
                <div class="shadow p-5 rounded-0 bg-white dark:bg-gray-dark mt-5">
                    <div class="mb-1">
                        <!-- Light Mode Heading -->
                        <h6 class="fw-bold mb-2 fs-5 dark-none text-dark">
                            {{ __('contact.heading') }}
                        </h6>
                        <!-- Dark Mode Heading -->
                        <h6 class="fw-bold mb-2 fs-5 dark-inline-block text-white">
                            {{ __('contact.heading') }}
                        </h6>

                        <br>

                        <!-- Light Mode Subheading -->
                        <p class="mx-auto mb-3 fs-7 dark-none text-dark" style="max-width:600px;">
                            {{ __('contact.subheading') }}
                        </p>
                        <!-- Dark Mode Subheading -->
                        <p class="mx-auto mb-3 fs-7 dark-inline-block text-light" style="max-width:600px;">
                            {{ __('contact.subheading') }}
                        </p>
                    </div>

                    {{-- Alert Message (لا يحتاج تكرار، يعمل تلقائيًا) --}}
                    <div id="contact-success" class="custom-alert hide">
                        @if(App::getLocale() === 'ar')
                            تم إرسال رسالتك بنجاح!
                        @else
                            Your message has been sent successfully!
                        @endif
                    </div>

                    <style>
                        .custom-alert {
                            background: #0d6efd;
                            color: white;
                            padding: 15px 20px;
                            height: auto;
                            border-radius: 0;
                            font-weight: 500;
                            margin-bottom: 15px;
                            opacity: 1;
                            transition: opacity 0.5s ease, height 0.5s ease, padding 0.5s ease, margin 0.5s ease;
                            overflow: hidden;
                        }
                        .custom-alert.hide {
                            opacity: 0;
                            height: 0;
                            padding: 0 20px;
                            margin: 0;
                            overflow: hidden;
                        }
                        .custom-alert.error {
                            background: #dc3545;
                        }
                    </style>

                    <form id="contactForm">
                        @csrf
                        <div class="row gy-3 gx-3">

                            {{-- الاسم --}}
                            <div class="col-12 col-md-6">
                                <!-- Light Label -->
                                <label for="name" class="form-label small fw-semibold fs-7 dark-none text-dark">
                                    {{ __('contact.name') }}
                                </label>
                                <!-- Dark Label -->
                                <label for="name" class="form-label small fw-semibold fs-7 dark-inline-block text-white">
                                    {{ __('contact.name') }}
                                </label>

                                <input
                                    type="text" id="name" name="name"
                                    class="form-control border rounded-0 px-3 py-2 fs-7
                                        bg-[rgb(227_232_239_/_var(--tw-border-opacity))]
                                        dark:bg-[rgb(44_48_59_/_var(--tw-bg-opacity))]
                                        text-dark dark:text-white
                                        border-stroke dark:border-transparent
                                        focus:border-primary dark:focus:border-primary"
                                    placeholder="{{ __('contact.name_placeholder') }}" required>
                            </div>

                            {{-- البريد الإلكتروني --}}
                            <div class="col-12 col-md-6">
                                <!-- Light Label -->
                                <label for="email" class="form-label small fw-semibold fs-7 dark-none text-dark">
                                    {{ __('contact.email') }}
                                </label>
                                <!-- Dark Label -->
                                <label for="email" class="form-label small fw-semibold fs-7 dark-inline-block text-white">
                                    {{ __('contact.email') }}
                                </label>

                                <input
                                    type="email" id="email" name="email"
                                    class="form-control border rounded-0 px-3 py-2 fs-7
                                        bg-[rgb(227_232_239_/_var(--tw-border-opacity))]
                                        dark:bg-[rgb(44_48_59_/_var(--tw-bg-opacity))]
                                        text-dark dark:text-white
                                        border-stroke dark:border-transparent
                                        focus:border-primary dark:focus:border-primary"
                                    placeholder="{{ __('contact.email_placeholder') }}" required>
                            </div>

                            {{-- الرسالة --}}
                            <div class="col-12">
                                <!-- Light Label -->
                                <label for="message" class="form-label small fw-semibold fs-7 dark-none text-dark">
                                    {{ __('contact.message') }}
                                </label>
                                <!-- Dark Label -->
                                <label for="message" class="form-label small fw-semibold fs-7 dark-inline-block text-white">
                                    {{ __('contact.message') }}
                                </label>

                                <textarea
                                    id="message" name="message" rows="3"
                                    class="form-control border rounded-0 px-3 py-2 fs-7
                                        bg-[rgb(227_232_239_/_var(--tw-border-opacity))]
                                        dark:bg-[rgb(44_48_59_/_var(--tw-bg-opacity))]
                                        text-dark dark:text-white
                                        border-stroke dark:border-transparent
                                        focus:border-primary dark:focus:border-primary"
                                    placeholder="{{ __('contact.message_placeholder') }}" required></textarea>
                            </div>

                            <!-- زر الإرسال (لا يحتاج تكرار، لأن Tailwind يدير الألوان) -->
                            <div class="col-12 mt-4">
                                <button type="submit"
                                        class="btn px-4 py-2 fs-7 text-white rounded-0 shadow-sm
                                            hover:bg-primary/90 transition w-100 w-lg-auto"
                                        style="background-color:#4A6CF7">
                                    {{ __('contact.submit') }}
                                </button>
                            </div>

                        </div>
                    </form>

                    {{-- JavaScript (لا تغيير مطلوب) --}}
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const form = document.getElementById('contactForm');
                            const alertBox = document.getElementById('contact-success');
                            const locale = "{{ App::getLocale() }}";

                            form.addEventListener('submit', function(e) {
                                e.preventDefault();

                                const formData = new FormData(form);
                                alertBox.classList.add('hide');
                                alertBox.classList.remove('error');

                                fetch("{{ route('contact.send') }}", {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                        'Accept': 'application/json',
                                    },
                                    body: formData
                                })
                                .then(response => {
                                    if (!response.ok) {
                                        return response.json().then(err => { throw err; });
                                    }
                                    return response.json();
                                })
                                .then(data => {
                                    if (data.success) {
                                        alertBox.classList.remove('hide');
                                        alertBox.textContent = data.message;
                                        form.reset();
                                        setTimeout(() => alertBox.classList.add('hide'), 5000);
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);

                                    let errorMsg = locale === 'ar'
                                        ? 'حدث خطأ، حاول مرة أخرى.'
                                        : 'An error occurred, please try again.';

                                    if (error.errors) {
                                        errorMsg = Object.values(error.errors).flat().join(' ');
                                    } else if (error.message) {
                                        errorMsg = error.message;
                                    }

                                    alertBox.classList.remove('hide');
                                    alertBox.classList.add('error');
                                    alertBox.textContent = errorMsg;

                                    setTimeout(() => {
                                        alertBox.classList.add('hide');
                                        setTimeout(() => alertBox.classList.remove('error'), 600);
                                    }, 5000);
                                });
                            });
                        });
                    </script>
                </div>
            </div>

            {{-- Newsletter Partial --}}
            <div class="col-12 col-lg-4">
                @include('partials.newsletter')
            </div>
        </div>
    </div>
</section>