<?php

namespace App\Services\Email\Contracts;

use App\Models\Message;

interface EmailProvider
{
    /**
     * Send email message
     */
    public function send(Message $message): array;

    /**
     * @return string
     */
    public function name(): string;
}
