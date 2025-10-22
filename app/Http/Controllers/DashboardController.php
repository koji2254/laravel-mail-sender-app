<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\MailingPlatform;

class DashboardController extends Controller
{

    public function index()
    {
        return view('pages.Dashboard');
    }

    // public function sendEmail()
    // {
    //     // ✅ Step 3: Send the mail if validation passes
    //     Mail::to($request->recipient_email)
    //         ->send(new MailingPlatform($request->email_message));

    //     // ✅ Step 4: Return with success feedback
    //     return back()->with('success', 'Email sent successfully!');
    // }


    public function sendEmail(Request $request)
    {
        // ✅ Step 2: Validate the inputs
        $request->validate([
            'email_message' => 'required|string',
            'recipient_email' => 'required|email',
        ]);

        // ✅ Step 3: Send the mail if validation passes
        Mail::to($request->recipient_email)
            ->send(new MailingPlatform($request->email_message));

        // ✅ Step 4: Return with success feedback
        return back()->with('success', 'Email sent successfully!');
    }


    // Now this block of code sends email via API route
    public function sendEmailApi(Request $request){
        // ✅ Step 2: Validate the inputs
        $request->validate([
            'email_message' => 'required|string',
            'recipient_email' => 'required|email',
        ]);

        // ✅ Step 3: Send the mail if validation passes
        Mail::to($request->recipient_email)
            ->send(new MailingPlatform($request->email_message));

        // ✅ Step 4: Return with success feedback
        return response()->json(['message' => 'Email sent successfully!'], 200);    
    }
}
