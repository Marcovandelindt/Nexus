<?php

declare(strict_types=1);

namespace App\Modules\Movies\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class CastMember extends Model
{
    protected $table = 'movies_cast';

    protected $fillable = [
        'movie_id',
        'tmdb_person_id',
        'name',
        'original_name',
        'character',
        'profile_path',
        'sort_order',
    ];

    /** @return BelongsTo<Movie, $this> */
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    public function profileUrl(string $size = 'w185'): ?string
    {
        if ($this->profile_path === null) {
            return null;
        }

        return 'https://image.tmdb.org/t/p/'.$size.$this->profile_path;
    }

    public function hasRomanizedName(): bool
    {
        return $this->name !== $this->original_name;
    }
}
