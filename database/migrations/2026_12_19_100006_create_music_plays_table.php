<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('music_plays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('track_id')->constrained('music_tracks')->cascadeOnDelete();
            $table->dateTime('played_at');
            $table->timestamps();

            $table->unique(['track_id', 'played_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('music_plays');
    }
};
