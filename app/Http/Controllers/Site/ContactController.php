<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\ContactService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public function show(Request $request)
    {
        $keys = array_column(config('rem.properties'), 'key');
        $property = in_array($request->query('property'), $keys, true) ? $request->query('property') : null;

        return view('site.contact', ['property' => $property, 'topics' => ContactService::TOPICS]);
    }

    public function store(Request $request, ContactService $contact)
    {
        // Honeypot: people never see this field, bots fill it in.
        if (! $request->filled('website')) {
            $contact->receive($request->validate([
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:190'],
                'phone' => ['nullable', 'string', 'max:40'],
                'topic' => ['required', Rule::in(ContactService::TOPICS)],
                'message' => ['required', 'string', 'max:3000'],
            ], [
                'required' => __('app.errors.required'),
                'email' => __('app.errors.email'),
                'max' => __('app.errors.too_long'),
            ]));
        }

        return redirect()->route('site.contact')->with('sent', true)->withFragment('form');
    }
}
