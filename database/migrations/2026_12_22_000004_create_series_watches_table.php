<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('series_watches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('episode_id')->constrained('series_episodes')->cascadeOnDelete();
            $table->enum('precision', ['date', 'month', 'year', 'ever'])->default('ever');
            $table->date('watched_date')->nullable();
            $table->timestamps();

            $table->index('episode_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('series_watches');
    }
};
