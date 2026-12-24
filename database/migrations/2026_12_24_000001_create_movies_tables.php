<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies_movies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('ulid', 26)->unique();
            $table->unsignedInteger('tmdb_id')->unique();
            $table->string('name');
            $table->string('original_name')->nullable();
            $table->text('overview')->nullable();
            $table->string('poster_path')->nullable();
            $table->string('backdrop_path')->nullable();
            $table->string('status')->nullable();
            $table->date('release_date')->nullable();
            $table->decimal('vote_average', 4, 2)->nullable();
            $table->unsignedSmallInteger('runtime')->nullable();
            $table->json('genres')->nullable();
            $table->timestamps();
        });

        Schema::create('movies_watches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained('movies_movies')->cascadeOnDelete();
            $table->string('precision');
            $table->date('watched_date')->nullable();
            $table->timestamps();
        });

        Schema::create('movies_cast', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained('movies_movies')->cascadeOnDelete();
            $table->unsignedInteger('tmdb_person_id');
            $table->string('name');
            $table->string('original_name')->nullable();
            $table->string('character')->nullable();
            $table->string('profile_path')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies_cast');
        Schema::dropIfExists('movies_watches');
        Schema::dropIfExists('movies_movies');
    }
};
