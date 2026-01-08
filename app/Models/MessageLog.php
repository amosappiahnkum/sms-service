<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageLog extends Model
{
    protected $fillable = [
        'uuid',
        'message_id',
        'event',
        'response',
    ];

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }
}
