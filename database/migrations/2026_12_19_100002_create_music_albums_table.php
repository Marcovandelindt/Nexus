<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('music_albums', function (Blueprint $table) {
            $table->id();
            $table->char('ulid', 26)->unique();
            $table->string('spotify_id')->unique();
            $table->string('name');
            $table->string('image_url')->nullable();
            $table->date('release_date')->nullable();
            $table->unsignedSmallInteger('total_tracks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('music_albums');
    }
};
