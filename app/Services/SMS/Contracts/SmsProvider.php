<?php

namespace App\Services\SMS\Contracts;

use App\Models\Message;

interface SmsProvider
{
    /**
     * Send SMS message
     *
     * @param Message $message
     * @return array { 'success' => bool, 'provider_ref' => string|null, 'response' => mixed }
     */
    public function send(Message $message): array;

    /**
     * @return string
     */
    public function name(): string;
}
