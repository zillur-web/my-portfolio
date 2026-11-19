<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'service' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        ContactMessage::query()->create($request->only(['name', 'email', 'subject', 'service', 'message']));

        try {
            $to = Setting::allCached()['email'] ?? 'zillur.web@gmail.com';
            Mail::to($to)->send(new ContactMail($request->all()));
        } catch (\Throwable $exception) {
            report($exception);
        }

        return response()->json([
            'status' => true,
            'message' => 'Got it. I will read this and reply.',
        ]);
    }
}
