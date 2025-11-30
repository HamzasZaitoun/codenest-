<?php

use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [
            'localeSessionRedirect',
            'localizationRedirect',
            'localeViewPath'
        ]
    ],
    function () {

        Route::get('/', fn() => view('index'))->name('home');
        Route::view('/services', 'features.features')->name('services');
        Route::view('/about', 'about.index')->name('about');

        /* Contact */
        Route::view('/contact', 'contact.contact')->name('contact');
        Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'store'])
            ->name('contact.send');

        // Pages routs  
        Route::get('/about-us', fn() => view('pages.aboutUs'))->name('pages.aboutUs');
        Route::get('/features', fn() => view('pages.features'))->name('pages.features');
        Route::get('/contact', fn() => view('pages.contact'))->name('pages.contact');
        Route::get('/ourwork', fn() => view('pages.ourWork'))->name('pages.ourWork');

        Route::view('/consultation', 'consultation.index')->name('consultation');

        Route::post('/newsletter/subscribe', function (Request $request) {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255'
            ]);
            return redirect()->back()->with('success', 'Subscribed successfully!');
        })->name('newsletter.subscribe');
        Route::post('/newsletter/subscribe', [\App\Http\Controllers\NewsletterController::class, 'subscribe'])
            ->name('newsletter.subscribe');
        Route::post('/footer-newsletter-subscribe', [\App\Http\Controllers\FooterNewsletterController::class, 'subscribe'])
            ->name('footer.newsletter.subscribe');
    }
);
