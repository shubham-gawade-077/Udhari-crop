<?php

namespace App\Http\Controllers\Website;

use App\Models\ContactUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class WebsiteController 
{

    public function sendContactMail(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'user_message' => $validated['message'],
        ];
        ContactUs::create($data);

        Mail::send('emails.contact', $data, function($message) use ($data) {
            $message->to('udharicrop@gmail.com')
                    ->subject('New Contact Form Submission');
        });

        return response()->json(['success' => true, 'message' => 'Your message was sent, thank you!']);
    }
}