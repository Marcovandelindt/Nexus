<?php

declare(strict_types=1);

namespace App\Modules\Series\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class CastMember extends Model
{
    protected $table = 'series_cast_members';

    protected $fillable = [
        'show_id',
        'tmdb_person_id',
        'name',
        'original_name',
        'character',
        'episode_count',
        'profile_path',
        'sort_order',
    ];

    /** @return BelongsTo<Show, $this> */
    public function show(): BelongsTo
    {
        return $this->belongsTo(Show::class);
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
