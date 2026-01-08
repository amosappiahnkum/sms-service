<?php

namespace App\Services\Email;

use App\Models\Message;
use App\Services\Email\Contracts\EmailProvider;
use App\Services\Email\Providers\SmtpProvider;

class EmailManager
{
    protected EmailProvider $provider;

    public function __construct()
    {
        $this->provider = new SmtpProvider();
    }

    public function send(Message $message): array
    {
        return $this->provider->send($message);
    }

    public function setProvider(EmailProvider $provider): void
    {
        $this->provider = $provider;
    }

    public function getProviderName(): string
    {
        return $this->provider->name();
    }
}
