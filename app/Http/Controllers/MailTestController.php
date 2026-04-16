<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;

class MailTestController extends Controller
{
    public function send()
    {
        try {
            Mail::raw('This is a test email from Mailtrap.', function ($message) {
                $message->to('test@example.com') // will be intercepted by Mailtrap
                        ->subject('Test Mailtrap Email');
            });

            return 'Mail sent successfully!';
        } catch (\Exception $e) {
            return 'Mail failed: ' . $e->getMessage();
        }
    }
}

