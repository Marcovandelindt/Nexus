<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('music_tracks', function (Blueprint $table) {
            $table->id();
            $table->char('ulid', 26)->unique();
            $table->string('spotify_id')->unique();
            $table->foreignId('album_id')->constrained('music_albums')->cascadeOnDelete();
            $table->string('title');
            $table->unsignedInteger('duration_ms');
            $table->unsignedTinyInteger('popularity')->nullable();
            $table->boolean('explicit')->default(false);
            $table->string('preview_url')->nullable();
            $table->unsignedSmallInteger('track_number')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('music_tracks');
    }
};
