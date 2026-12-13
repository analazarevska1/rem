<?php

namespace App\Services;

use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactService
{
    public const TOPICS = ['home', 'owner', 'invest', 'other'];

    /** Saves the message first, so nothing is lost if the e-mail fails. */
    public function receive(array $data): ContactMessage
    {
        $message = ContactMessage::create($data);

        $body = implode("\n", [
            "Name: {$message->name}",
            "Email: {$message->email}",
            'Phone: '.($message->phone ?: '-'),
            "Topic: {$message->topic}",
            '',
            $message->message,
        ]);

        try {
            Mail::raw($body, fn ($mail) => $mail
                ->to(config('rem.contact_to'))
                ->replyTo($message->email, $message->name)
                ->subject("REM website: {$message->name}"));
        } catch (Throwable $e) {
            report($e);
        }

        return $message;
    }
}
