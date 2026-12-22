<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('series_episodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('season_id')->constrained('series_seasons')->cascadeOnDelete();
            $table->foreignId('show_id')->constrained('series_shows')->cascadeOnDelete();
            $table->unsignedBigInteger('tmdb_id');
            $table->unsignedSmallInteger('episode_number');
            $table->string('name');
            $table->text('overview')->nullable();
            $table->date('air_date')->nullable();
            $table->string('still_path')->nullable();
            $table->timestamps();

            $table->unique(['season_id', 'episode_number']);
            $table->index('show_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('series_episodes');
    }
};
