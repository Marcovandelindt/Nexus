<?php

declare(strict_types=1);

namespace App\Modules\Music\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

final class Credential extends Model
{
    protected $table = 'music_credentials';

    protected $fillable = [
        'access_token',
        'refresh_token',
        'expires_at',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'access_token' => 'encrypted',
        'refresh_token' => 'encrypted',
        'expires_at' => 'datetime',
    ];

    public function isExpired(): bool
    {
        return Carbon::now()->gte($this->expires_at);
    }
}
