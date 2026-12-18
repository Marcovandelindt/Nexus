<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class GameNote extends Model
{
    protected $table = 'ps_game_notes';

    protected $fillable = [
        'ulid',
        'game_id',
        'body',
    ];

    /** @return BelongsTo<Game, $this> */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class, 'game_id');
    }
}
