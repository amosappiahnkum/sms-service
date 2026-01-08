<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Message extends Model
{
    protected $fillable = [
        'uuid',
        'app_id',
        'type',
        'channel',
        'to',
        'subject',
        'body',
        'status',
        'provider',
        'provider_reference',
        'retries',
        'scheduled_at',
        'sent_at',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    public function app(): BelongsTo
    {
        return $this->belongsTo(App::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(MessageLog::class);
    }
}
