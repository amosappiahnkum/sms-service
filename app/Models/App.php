<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class App extends Model
{
    protected $fillable = [
        'name',
        'api_key',
        'rate_limit',
        'active',
    ];

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
}
