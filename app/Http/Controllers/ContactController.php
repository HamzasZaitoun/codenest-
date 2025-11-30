<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'message' => 'required|string|max:1000',
            ]);

            $emails = array_filter(array_map('trim', explode(',', env('CONTACT_EMAIL', env('MAIL_FROM_ADDRESS')))));

            Mail::raw(
                "Name: {$validated['name']}\nEmail: {$validated['email']}\nMessage:\n{$validated['message']}",
                function ($mail) use ($emails) {
                    $mail->to($emails)
                        ->subject('New Contact Form Submission');
                }
            );

            $message = App::getLocale() === 'ar'
                ? 'تم إرسال رسالتك بنجاح!'
                : 'Your message has been sent successfully!';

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
