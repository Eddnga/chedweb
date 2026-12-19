<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\Product;
use App\Models\Subscriber;
use App\Notifications\NewEnquiry;
use App\Support\Content;
use App\Support\SafeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** What visitors send: requests (contact, product orders) and newsletter sign-ups */
class FormController extends Controller
{
    public function enquiry(Request $request)
    {
        // Bots fill in the hidden field; act as if it worked and keep nothing
        if ($request->filled('website')) {
            return back()->with('enquiry_sent', true)->withFragment('request');
        }

        $data = $request->validateWithBag('enquiry', [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^\+?[0-9 ()-]{7,}$/', 'required_without:email'],
            'email' => ['nullable', 'email:filter', 'max:160', 'required_without:phone'],
            'need' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:3000'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'page' => ['nullable', 'string', 'max:200'],
        ], [
            'phone.required_without' => 'Give us a phone number or an email, so we can reply.',
            'email.required_without' => 'Give us a phone number or an email, so we can reply.',
            'phone.regex' => 'That phone number does not look right.',
        ]);

        $product = isset($data['product_id']) ? Product::find($data['product_id']) : null;
        $enquiry = Enquiry::create([
            'name' => Str::squish($data['name']),
            'phone' => $data['phone'] ?? null,
            'email' => isset($data['email']) ? Str::lower($data['email']) : null,
            'need' => $product?->name ?? ($data['need'] ?? null),
            'message' => $data['message'] ?? null,
            'product_id' => $product?->id,
            'page' => '/' . ltrim((string) ($data['page'] ?? ''), '/'),
            'ip' => $request->ip(),
        ]);

        // Tell the team after the page has answered; a mail problem never stops the request being saved
        SafeMail::later(Content::get('notify_email') ?: Content::get('contact_email'), new NewEnquiry($enquiry));

        return back()->with('enquiry_sent', true)->withFragment('request');
    }

    public function subscribe(Request $request)
    {
        if ($request->filled('website')) {
            return back()->with('subscribed', 'Thank you, you are subscribed.')->withFragment('newsletter');
        }

        $data = $request->validateWithBag('subscribe', [
            'email' => ['required', 'email:filter', 'max:160'],
            'source' => ['nullable', 'string', 'max:200'],
        ]);
        $email = Str::lower(trim($data['email']));

        $subscriber = Subscriber::firstOrNew(['email' => $email]);
        $subscriber->fill(['unsubscribed_at' => null, 'source' => $subscriber->source ?: '/' . ltrim((string) ($data['source'] ?? ''), '/'), 'ip' => $request->ip()])->save();

        return back()->with('subscribed', 'Thank you, you are subscribed.')->withFragment('newsletter');
    }

    public function unsubscribe(string $token)
    {
        $subscriber = Subscriber::where('token', $token)->first();
        $subscriber?->update(['unsubscribed_at' => $subscriber->unsubscribed_at ?? now()]);

        return view('site.message', [
            'eyebrow' => 'newsletter',
            'heading' => $subscriber ? 'You are unsubscribed.' : 'This link is not valid any more.',
            'text' => $subscriber ? 'You will not get any more emails from us. Changed your mind? Sign up again at the bottom of any page.' : 'You may already be unsubscribed.',
        ]);
    }
}
