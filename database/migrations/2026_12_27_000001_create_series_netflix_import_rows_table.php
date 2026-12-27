<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('series_netflix_import_rows', function (Blueprint $table) {
            $table->id();
            $table->string('raw_title');
            $table->date('watched_on')->nullable();
            $table->string('show_name')->nullable();
            $table->unsignedSmallInteger('season_number')->nullable();
            $table->string('episode_name')->nullable();
            $table->foreignId('episode_id')->nullable()->constrained('series_episodes')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('series_netflix_import_rows');
    }
};
