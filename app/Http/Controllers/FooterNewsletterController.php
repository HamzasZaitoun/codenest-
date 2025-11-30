<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\ValidationException;

class FooterNewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email|max:255',
            ]);

            $emails = array_filter(array_map('trim', explode(',', env('NEWSLETTER_EMAIL', env('MAIL_FROM_ADDRESS')))));

            Mail::raw(
                "New Newsletter Subscription (Footer):\n\nEmail: {$validated['email']}",
                function ($mail) use ($emails) {
                    $mail->to($emails)
                        ->subject('New Footer Newsletter Subscription');
                }
            );

            $message = App::getLocale() === 'ar'
                ? 'تم الاشتراك بنجاح في النشرة البريدية!'
                : 'You have successfully subscribed to our newsletter!';

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
