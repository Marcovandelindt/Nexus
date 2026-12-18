<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class GameTodo extends Model
{
    protected $table = 'ps_game_todos';

    protected $fillable = [
        'ulid',
        'game_id',
        'body',
        'location',
        'completed',
        'completed_at',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    /** @return BelongsTo<Game, $this> */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class, 'game_id');
    }
}
