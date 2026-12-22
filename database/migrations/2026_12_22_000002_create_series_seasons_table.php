<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('series_seasons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('show_id')->constrained('series_shows')->cascadeOnDelete();
            $table->unsignedBigInteger('tmdb_id');
            $table->unsignedSmallInteger('season_number');
            $table->string('name');
            $table->text('overview')->nullable();
            $table->string('poster_path')->nullable();
            $table->unsignedSmallInteger('episode_count')->nullable();
            $table->date('air_date')->nullable();
            $table->timestamps();

            $table->unique(['show_id', 'season_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('series_seasons');
    }
};
