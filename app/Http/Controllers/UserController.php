<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function sendEmail(Request $request)
    {
        $email = $request->input('email');
        $fullName = $request->input('full_name');
        $helpTopic = $request->input('help_topic');

        $message = "
        Full Name:$fullName
        Email: $email
        Message: $helpTopic";

        Mail::raw($message, function ($mail) {
        $mail->to('clerene212@gmail.com')               
             ->from('clerene212@gmail.com', 'Website Partnership Form')
             ->subject('New Contact Message');
    });


        return back()->with('success', 'Message sent successfully!');
    }
}
