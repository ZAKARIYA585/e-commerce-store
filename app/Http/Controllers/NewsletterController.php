<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:191']]);
        NewsletterSubscriber::updateOrCreate(['email' => $data['email']], ['subscribed' => true, 'unsubscribed_at' => null]);

        return back()->with('status', 'Newsletter subscription saved.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'exists:newsletter_subscribers,email']]);
        NewsletterSubscriber::where('email', $data['email'])->update(['subscribed' => false, 'unsubscribed_at' => now()]);

        return back()->with('status', 'Newsletter subscription cancelled.');
    }
}
