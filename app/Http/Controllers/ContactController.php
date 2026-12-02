<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'subject' => ['required', 'string', 'in:Paper submission,Registration,Travel & visa,Other'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        // TODO: send to the organizers' mailbox once the contact address and
        // mail settings are confirmed (Mail::to(config('ic2s.contact_email'))...).
        Log::info('IC2S contact form message', $data);

        return back()->with('status', 'Thank you, your message has been sent to the organizing committee.');
    }
}
