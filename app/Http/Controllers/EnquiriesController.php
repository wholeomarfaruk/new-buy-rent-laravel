<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Enquiries;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use App\Models\Agency;
use App\Models\Agent;
class EnquiriesController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot: if the hidden field is filled, it's a bot
        if (!empty($request->input('website_url'))) {
            return redirect()->back()->with('success', 'Enquiry sent successfully!');
        }

        // Google reCAPTCHA v2 verification
        $recaptchaToken = $request->input('g-recaptcha-response');
        if (empty($recaptchaToken)) {
            return redirect()->back()->withErrors(['g-recaptcha-response' => 'Please complete the reCAPTCHA.'])->withInput();
        }

        $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => config('services.recaptcha.secret_key'),
            'response' => $recaptchaToken,
            'remoteip' => $request->ip(),
        ]);

        if (!$recaptchaResponse->successful() || !$recaptchaResponse->json('success') || $recaptchaResponse->json('score', 0) < 0.5) {
            return redirect()->back()->withErrors(['g-recaptcha-response' => 'reCAPTCHA verification failed. Please try again.'])->withInput();
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'subject' => 'required',
            'message' => 'required'
        ]);

        $agency_id = $request->agency_id ?? null;
        $agent_id = $request->agent_id ?? null;
        $property_id = $request->property_id ?? null;



        $enquiry = new Enquiries();
        $enquiry->agency_id = $agency_id;
        $enquiry->agent_id = $agent_id;
        $enquiry->property_id = $property_id;
        $enquiry->name = $request->name;
        $enquiry->email = $request->email;
        $enquiry->phone = $request->phone;
        $enquiry->subject = $request->subject;
        $enquiry->message = $request->message;
        $enquiry->save();


        if ($agency_id) {

            $agency= Agency::where('id',$agency_id)->first();
            $maildata = [
                'client_name' => $request->name,
                'user_name' => $agency->name,
                'login_url' => route('login'),

            ];
            $agency_email = $agency->email;
            Mail::send('mails.enquiry_notification', $maildata, function ($message) use ($agency_email) {
                $message->from(config('mail.from.address'));
                $message->to($agency_email);
                $message->subject('New Enquiry Received – Respond Quickly!');
            });
        }

        if ($agent_id) {
            $agent= Agent::where('id',$agent_id)->first();

            $maildata = [
                'client_name' => $request->name,
                'user_name' => $agent->name,
                'login_url' => route('login'),

            ];
            $agent_email = $agent->email;
            Mail::send('mails.enquiry_notification', $maildata, function ($message) use ($agent_email) {
                $message->from(config('mail.from.address'));
                $message->to($agent_email);
                $message->subject('New Enquiry Received – Respond Quickly!');
            });
        }

        if ($request->email) {
            $clientMailData = [
                'client_name' => $request->name,
                // add any other data your thanks_email template expects…
            ];
            Mail::send('mails.thanks_email', $clientMailData, function ($message) use ($request) {
                $message->from(config('mail.from.address'), config('mail.from.name'));
                $message->to($request->email);
                $message->subject('Thank you for your enquiry!');
            });
        }

        return redirect()->back()->with('success', 'Enquiry sent successfully!');
    }

}
