@extends('layouts.app')
@section('title', __('home.title'))

@section('content')
<section id="hero-1" class="hero-section py-5 my-5">
    <div class="container mt-5 mb-4 pt-4 pb-4">

        <div class="d-flex flex-wrap align-items-center justify-content-between">

            <div class="glow-wrapper" style="flex:1 1 45%; display:flex; justify-content:center; margin-bottom:20px;
                order: 1;">
                <div class="glow-card" style="width:100%; max-width: 100%;">
                    <div class="code-window-buttons" style="display:flex; gap:8px; margin-bottom:12px;">
                        <div style="width:12px; height:12px; border-radius:50%; background:#ff5f56;"></div>
                        <div style="width:12px; height:12px; border-radius:50%; background:#ffbd2e;"></div>
                        <div style="width:12px; height:12px; border-radius:50%; background:#27c93f;"></div>
                    </div>
                    <pre><code id="typewriter"></code></pre>
                </div>
            </div>
            <div class="text-column" style="flex:1 1 50%; min-width:280px; padding:0 15px;
                order: 0;">
                <p class="text-primary fw-bold d-inline-flex align-items-center gap-2 px-3 py-2 mb-4 mt-4"
                   style="border: 1px solid #0d6efd; border-radius: 25px; line-height: 1.6;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round" class="lucide lucide-sparkles h-4 w-4 text-primary">
                         <path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"></path>
                         <path d="M20 3v4"></path>
                         <path d="M22 5h-4"></path>
                         <path d="M4 17v2"></path>
                         <path d="M5 18H3"></path>
                    </svg>
                    {{ trans_choice('home.trusted_by', 50, ['count' => 50]) }}
                </p>

                <h1 class="display-5 fw-bolder mb-3" style="line-height:1.3;">
                    {{ __('home.headline') }}
                </h1>

                <p style="max-width:500px; line-height:1.7;">
                    {{ __('home.subhead') }}
                </p>

                <div class="d-grid gap-3 d-sm-flex mt-4">
                    <a href="https://wa.me/962790648322" target="_blank" 
                        class="btn custom-whatsapp-btn"
                        style="border-radius:10px !important;">
                        {{ __('home.cta_consult') }}
                    </a>
                    <a href="{{ LaravelLocalization::localizeUrl(route('home')) }}#features-1"
                        class="btn btn-outline-secondary dark-none text-dark px-3"
                        style="border-radius:10px;">
                        {{ __('nav.services') }}
                    </a>

                    <a href="{{ LaravelLocalization::localizeUrl(route('home')) }}#features-1"
                        class="btn btn-outline-secondary dark-inline-block text-white px-3"
                        style="border-radius:10px;">
                        {{ __('nav.services') }}
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection