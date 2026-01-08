<?php

namespace App\Services\SMS\Providers;

use App\Models\Message;
use App\Services\SMS\Contracts\SmsProvider;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class MnotifyProvider implements SmsProvider
{
    public function send(Message $message): array
    {
        $data = [
            'recipient' => [$message->to],
            'sender' => env('MNOTIFY_SENDER_ID'),
            'message' => $message->body,
            'is_schedule' => false,
            'schedule_date' => ''
        ];

        $url = env('MNOTIFY_BASE_URL') . '/sms/quick?key=' . env('MNOTIFY_API_KEY');
        try {
            $res = Http::timeout(10)->withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($url, $data);

            return [
                'success' => $res->successful(),
                'provider_ref' => null,
                'response' => $res->body()
            ];

        } catch (ConnectionException $e) {
            return [
                'success' => false,
                'provider_ref' => null,
                'response' => $e->getMessage()
            ];
        }
    }

    public function name(): string
    {
        return 'Mnotify';
    }
}
