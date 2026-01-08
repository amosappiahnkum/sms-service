<?php

namespace App\Jobs;

use App\Models\Message;
use App\Services\Email\EmailManager;
use App\Services\SMS\SmsManager;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Throwable;

class SendMessageJob implements ShouldQueue
{
    use Dispatchable, Queueable, InteractsWithQueue;

    public int $tries = 5;
    public array $backoff = [60, 300, 900];

    public function __construct(
        public Message $message
    ) {}

    public function handle(SmsManager $smsManager, EmailManager $emailManager): void
    {
        if ($this->message->type === 'sms') {
            $result = $smsManager->send($this->message);
        } else {
            $result = $emailManager->send($this->message);
        }

//        $this->message->update([
//            'status' => $result['success'] ? 'sent' : 'failed',
//            'provider' => $this->message->type === 'sms'
//                ? $smsManager->getProviderName()
//                : $emailManager->getProviderName(),
//            'provider_reference' => $result['provider_ref'] ?? null,
//            'meta' => ['response' => $result['response']],
//            'sent_at' => $result['success'] ? now() : null,
//        ]);

        $this->message->update([
            'status' => $result['success'] ? 'sent' : 'failed',
            'provider' => $result['provider'] ?? null,
            'provider_reference' => $result['provider_ref'] ?? null,
            'meta' => ['response' => $result['response']],
            'sent_at' => $result['success'] ? now() : null,
        ]);
    }

    public function failed(Throwable $e): void
    {
        $this->message->update([
            'status' => 'failed'
        ]);
    }
}
