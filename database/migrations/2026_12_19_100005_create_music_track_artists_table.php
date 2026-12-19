<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('music_track_artists', function (Blueprint $table) {
            $table->foreignId('track_id')->constrained('music_tracks')->cascadeOnDelete();
            $table->foreignId('artist_id')->constrained('music_artists')->cascadeOnDelete();
            $table->primary(['track_id', 'artist_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('music_track_artists');
    }
};
