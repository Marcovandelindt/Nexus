<?php

declare(strict_types=1);

namespace App\Modules\Movies\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Watch extends Model
{
    protected $table = 'movies_watches';

    protected $fillable = [
        'movie_id',
        'precision',
        'watched_date',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'watched_date' => 'date',
    ];

    /** @return BelongsTo<Movie, $this> */
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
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
