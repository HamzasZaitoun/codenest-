<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">


@if(app()->getLocale() === 'ar')
    <title>@yield('title', 'فريق CodeNest: تطوير مواقع احترافية في الأردن | برمجة وتصميم ويب')</title>
@else
    <title>@yield('title', 'CodeNest Team: Professional Web Development Jordan | Programming and Web Design')</title>
@endif


@if(app()->getLocale() === 'ar')
    <meta name="description" content="@yield('description', 'فريق CodeNest متخصص في تطوير مواقع الويب الاحترافية والتجارة الإلكترونية في الأردن. نقدم حلول ويب متكاملة، تصميم متجاوب، وخدمات برمجة متقدمة. اطلب عرض سعر اليوم.')">
@else
    <meta name="description" content="@yield('description', 'CodeNest is a specialized programming team for web development and e-commerce in Jordan. We offer complete web solutions, responsive design, and advanced programming services. Request a quote today.')">
@endif

@if(app()->getLocale() === 'ar')
    <meta name="keywords" content="فريق برمجة الأردن, تطوير مواقع احترافي, خبراء تصميم ويب عمان, برمجة متقدمة, تصميم متجر إلكتروني, خدمات CodeNest البرمجية">
@else
    <meta name="keywords" content="Programming team Jordan, professional web development, web design experts Amman, advanced programming, e-commerce site design, CodeNest programming services">
@endif

<link rel="canonical" href="{{ url()->current() }}">

<link rel="icon" href="{{ asset('images/logo-t.png') }}" sizes="64x64" type="image/png">


<link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">


<link rel="apple-touch-icon" href="{{ asset('images/logo-t-180.png') }}">



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
<link href="{{ asset('css/theme.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.lineicons.com/2.0/LineIcons.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<meta name="csrf-token" content="{{ csrf_token() }}">

<script src="{{ asset('js/script.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="{{ asset('js/app.js') }}" defer></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

@if(app()->getLocale()==='ar')
  <style>
    body.rtl { direction: rtl; text-align: right; }
    .navbar .navbar-nav { margin-right: auto; margin-left: 0; }
  </style>
@endif