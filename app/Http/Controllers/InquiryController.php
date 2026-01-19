<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function showContact()
    {
        $user_name = session('user_name', '');
        $user_email = session('user_email', '');
        $is_logged_in = session('user_loggedin', false);

        return view('contact', compact('user_name', 'user_email', 'is_logged_in'));
    }

    public function store(Request $request)
    {
        // Check if user is logged in
        if (!session('user_loggedin')) {
            return back()->with('error', 'Please login first to send a message.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Inquiry::create([
            'user_id' => session('user_id'),
            'sender_name' => $request->name,
            'sender_email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'Pending'
        ]);

        return back()->with('success', 'Message Sent Successfully! We will contact you soon.');
    }

    public function userInquiries(Request $request)
    {
        $user_id = session('user_id');

        $inquiries = Inquiry::where('user_id', $user_id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $user_name = session('user_name', '');
        $user_email = session('user_email', '');
        $is_logged_in = true;

        return view('my-inquiries', compact('inquiries', 'user_name', 'user_email', 'is_logged_in'));
    }
}
