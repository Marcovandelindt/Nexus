<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

final class Game extends Model
{
    protected $table = 'ps_games';

    protected $fillable = [
        'ulid',
        'external_id',
        'name',
        'platform',
        'cover_path',
        'price',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'price' => 'decimal:2',
    ];

    /** @return HasMany<Session, $this> */
    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class, 'game_id');
    }

    public function coverUrl(): ?string
    {
        return $this->cover_path !== null
            ? Storage::url($this->cover_path)
            : null;
    }

    public function formattedPrice(): ?string
    {
        return $this->price !== null
            ? '€ ' . number_format((float) $this->price, 2, ',', '.')
            : null;
    }

    public function formattedTotalPlay(): string
    {
        return self::formatSeconds((int) ($this->sessions_sum_duration_seconds ?? 0));
    }

    public static function formatSeconds(int $seconds): string
    {
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);

        if ($hours > 0 && $minutes > 0) {
            return "{$hours}h {$minutes}m";
        }

        if ($hours > 0) {
            return "{$hours}h";
        }

        return "{$minutes}m";
    }
}
