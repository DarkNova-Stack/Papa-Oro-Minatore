<?php

namespace App\Http\Controllers;

use App\Mail\ContactAutoReply;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        Contact::create($validated);

        Mail::to($validated['email'])->send(new ContactAutoReply($validated['name']));

        return back()->with('contact_success', 'Thank you! We have received your message and sent a confirmation to your email.');
    }

    public function adminIndex()
    {
        $contacts = Contact::orderBy('id', 'desc')->paginate(10);
        return view('dashboard.dashboard-contacts', compact('contacts'));
    }
}
