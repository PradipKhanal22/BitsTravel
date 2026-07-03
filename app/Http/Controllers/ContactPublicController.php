<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Subscriber;
use App\Http\Requests\StoreContactRequest;
use Illuminate\Http\Request;

class ContactPublicController extends Controller
{
    public function store(StoreContactRequest $request)
    {
        ContactMessage::create($request->validated());

        return redirect()->back()
            ->with('success', 'Your message has been sent successfully. We will get back to you soon!');
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $subscriber = Subscriber::firstOrCreate(
            ['email' => $request->email],
            ['status' => true]
        );

        if ($subscriber->wasRecentlyCreated) {
            return redirect()->back()
                ->with('success', 'You have been subscribed to our newsletter!');
        }

        return redirect()->back()
            ->with('error', 'This email is already subscribed to our newsletter.');
    }

    public function visaInquiry(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $data['type'] = 'visa_inquiry';

        ContactMessage::create($data);

        return redirect()->back()
            ->with('success', 'Your visa inquiry has been submitted successfully!');
    }
}
