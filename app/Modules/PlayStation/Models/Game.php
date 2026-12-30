<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * @property string|null $sessions_max_started_at  Injected by withMax('sessions', 'started_at')
 * @property int|null    $sessions_sum_duration_seconds  Injected by withSum('sessions', 'duration_seconds')
 */
final class Game extends Model
{
    protected $table = 'ps_games';

    protected $fillable = [
        'ulid',
        'external_id',
        'name',
        'platform',
        'cover_path',
        'np_communication_id',
        'price',
        'is_hidden',
        'story_completed_at',
        'story_completion_minutes',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'price' => 'decimal:2',
        'is_hidden' => 'boolean',
        'story_completed_at' => 'date',
        'story_completion_minutes' => 'integer',
    ];

    /** @return HasMany<Session, $this> */
    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class, 'game_id');
    }

    /** @return HasMany<GameCost, $this> */
    public function costs(): HasMany
    {
        return $this->hasMany(GameCost::class, 'game_id');
    }

    /** @return HasMany<Trophy, $this> */
    public function trophies(): HasMany
    {
        return $this->hasMany(Trophy::class, 'game_id');
    }

    /** @return HasMany<GameNote, $this> */
    public function notes(): HasMany
    {
        return $this->hasMany(GameNote::class, 'game_id')->orderByDesc('created_at');
    }

    /** @return HasMany<GameTodo, $this> */
    public function todos(): HasMany
    {
        return $this->hasMany(GameTodo::class, 'game_id')->orderByRaw('completed ASC, created_at ASC');
    }

    /** @param Collection<int, GameCost> $costs */
    public function totalPrice(Collection $costs): ?string
    {
        if ($this->price === null && $costs->isEmpty()) {
            return null;
        }

        $total = (float) ($this->price ?? 0) + $costs->sum('price');

        return '€ '.number_format($total, 2, ',', '.');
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
            ? '€ '.number_format((float) $this->price, 2, ',', '.')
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
