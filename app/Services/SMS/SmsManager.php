<?php

namespace App\Services\SMS;

use App\Models\Message;
use App\Services\SMS\Contracts\SmsProvider;
use App\Services\SMS\Providers\HubtelProvider;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SmsManager
{
    /** @var SmsProvider[] */
    protected array $providers = [];

    /**
     * @throws \Exception
     */
    public function __construct()
    {
//        $this->provider = new MnotifyProvider();
//        $this->provider = new HubtelProvider();
        foreach (config('sms.providers', []) as $providerClass) {
            if (! class_exists($providerClass)) {
                continue;
            }

            $this->providers[] = app($providerClass);
        }

        if (empty($this->providers)) {
            throw new \Exception('No SMS providers configured');
        }
    }

    public function send(Message $message): array
    {
        foreach ($this->providers as $provider) {
            $result = $provider->send($message);

            // Log attempt
            $message->logs()->create([
                'uuid' => Str::uuid()->toString(),
                'event' => 'provider_attempt',
                'response' => json_encode([
                    'provider' => $provider->name(),
                    'result' => $result,
                ]),
            ]);

            if ($result['success'] === true) {
                return array_merge($result, [
                    'provider' => $provider->name(),
                ]);
            }

            Log::warning('SMS provider failed', [
                'provider' => $provider->name(),
                'message_id' => $message->id,
                'response' => $result['response'] ?? null,
            ]);
        }

        return [
            'success' => false,
            'provider' => null,
            'provider_ref' => null,
            'response' => 'All SMS providers failed',
        ];
//        return $this->provider->send($message);
    }

    public function setProvider(SmsProvider $provider): void
    {
        $this->provider = $provider;
    }

    public function getProviderName(): string
    {
        return $this->provider->name();
    }
}
