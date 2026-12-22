<?php

declare(strict_types=1);

namespace App\Modules\Series\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Watch extends Model
{
    protected $table = 'series_watches';

    protected $fillable = [
        'episode_id',
        'precision',
        'watched_date',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'watched_date' => 'date',
    ];

    /** @return BelongsTo<Episode, $this> */
    public function episode(): BelongsTo
    {
        return $this->belongsTo(Episode::class);
    }

    public function formattedDate(): string
    {
        return match ($this->precision) {
            'date' => $this->watched_date->format('d M Y'),
            'month' => $this->watched_date->format('F Y'),
            'year' => $this->watched_date->format('Y'),
            default => 'Ooit',
        };
    }
}
