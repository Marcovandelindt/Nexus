<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class GameCost extends Model
{
    protected $table = 'ps_game_costs';

    protected $fillable = [
        'ulid',
        'game_id',
        'label',
        'price',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'price' => 'decimal:2',
    ];

    /** @return BelongsTo<Game, $this> */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class, 'game_id');
    }

    public function formattedPrice(): string
    {
        return '€ ' . number_format((float) $this->price, 2, ',', '.');
    }
}
