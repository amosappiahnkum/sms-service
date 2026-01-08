<?php

namespace App\Services\SMS\Providers;

use App\Models\Message;
use App\Services\SMS\Contracts\SmsProvider;
use Illuminate\Support\Facades\Http;

class HubtelProvider implements SmsProvider
{
    private string $baseUrl;
    private string $clientId;
    private string $clientSecret;
    private string $senderId;

    public function __construct()
    {
        $this->baseUrl = env('HUBTEL_BASE_URL');
        $this->clientId = env('HUBTEL_CLIENT_ID');
        $this->clientSecret = env('HUBTEL_CLIENT_SECRET');
        $this->senderId = env('HUBTEL_SENDER_ID');
    }

    public function send(Message $message): array
    {
        try {
            $phone = $message->to;

            $message = urlencode($message->body);

            $url = "$this->baseUrl/messages/send?clientid=$this->clientId&clientsecret=$this->clientSecret&from=$this->senderId&to=$phone&content=$message";

            $res = Http::timeout(10)->get($url);

            return [
                'success' => $res->successful(),
                'provider_ref' => null,
                'response' => $res->body()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'provider_ref' => null,
                'response' => $e->getMessage()
            ];
        }
    }

    public function name(): string
    {
        return 'Hubtel';
    }
}
