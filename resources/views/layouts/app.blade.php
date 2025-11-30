<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
  @include('partials.head')
</head>

<body class="d-flex flex-column min-vh-100 {{ app()->getLocale() === 'ar' ? 'rtl' : '' }}">
  @include('partials.bg-svg')

  @include('partials.navbar')

  <main class="flex-grow-1 container py-1">
    @yield('content')
    @include('partials.about')
    @include('partials.features')
    @include('partials.ourWork')
    @include('partials.contact')
  </main>

  @include('partials.footer')

</body>

</html>