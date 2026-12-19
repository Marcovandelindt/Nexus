<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Trophy extends Model
{
    protected $table = 'ps_trophies';

    protected $fillable = [
        'ulid',
        'game_id',
        'external_id',
        'title',
        'description',
        'type',
        'icon_url',
        'earned_rate',
        'earned',
        'earned_at',
        'progress',
        'progress_rate',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'earned' => 'boolean',
        'earned_at' => 'datetime',
        'earned_rate' => 'decimal:2',
        'progress_rate' => 'decimal:2',
    ];

    /** @return BelongsTo<Game, $this> */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class, 'game_id');
    }

    /** @return list<string> */
    public static function typeOrder(): array
    {
        return ['platinum', 'gold', 'silver', 'bronze'];
    }
}
