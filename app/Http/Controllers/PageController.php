<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** The fixed pages: about, contact (with its form), privacy and terms. */
class PageController extends Controller
{
    public function about(): View
    {
        return view('news.pages.about');
    }

    public function contact(): View
    {
        return view('news.pages.contact');
    }

    public function privacy(): View
    {
        return view('news.pages.privacy');
    }

    public function terms(): View
    {
        return view('news.pages.terms');
    }

    /**
     * The contact form. Rate-limited in the routes; `website` is a hidden field people never
     * see, so a value in it means a bot, which gets the same thank-you and nothing is sent.
     */
    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        if ($request->filled('website')) {
            return back()->with('sent', true);
        }

        try {
            Mail::to(config('dispatch.contact_email') ?: config('mail.from.address'))->send(new ContactMessage($data));
        } catch (\Throwable $e) {
            Log::error('Contact form: the message could not be sent', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['message' => 'Sorry, your message could not be sent just now. Please try again later.']);
        }

        return back()->with('sent', true);
    }
}
