<?php

namespace App\Services\Email\Providers;

use App\Models\Message;
use App\Services\Email\Contracts\EmailProvider;
use Illuminate\Support\Facades\Mail;

class SmtpProvider implements EmailProvider
{

    public function send(Message $message): array
    {
        try {
            Mail::raw($message->body, function ($mail) use ($message) {
                $mail->to($message->to)->subject($message->subject);
            });

            return [
                'success' => true,
                'provider_ref' => null,
                'response' => 'Email sent via SMTP',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'provider_ref' => null,
                'response' => $e->getMessage(),
            ];
        }
    }

    public function name(): string
    {
        return 'smtp';
    }
}
