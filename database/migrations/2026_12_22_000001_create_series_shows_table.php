<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('series_shows', function (Blueprint $table) {
            $table->id();
            $table->string('ulid', 26)->unique();
            $table->unsignedBigInteger('tmdb_id')->unique();
            $table->string('name');
            $table->string('original_name')->nullable();
            $table->text('overview')->nullable();
            $table->string('poster_path')->nullable();
            $table->string('backdrop_path')->nullable();
            $table->string('status')->nullable();
            $table->date('first_air_date')->nullable();
            $table->decimal('vote_average', 4, 2)->nullable();
            $table->json('genres')->nullable();
            $table->timestamps();

            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('series_shows');
    }
};
