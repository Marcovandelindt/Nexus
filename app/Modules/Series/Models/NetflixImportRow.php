<?php

declare(strict_types=1);

namespace App\Modules\Series\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class NetflixImportRow extends Model
{
    protected $table = 'series_netflix_import_rows';

    protected $fillable = [
        'raw_title',
        'watched_on',
        'show_name',
        'season_number',
        'episode_name',
        'episode_id',
        'is_done',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'watched_on' => 'date',
        'is_done' => 'boolean',
    ];

    /** @return BelongsTo<Episode, $this> */
    public function episode(): BelongsTo
    {
        return $this->belongsTo(Episode::class);
    }

    public function isMatched(): bool
    {
        return $this->episode_id !== null;
    }
}
