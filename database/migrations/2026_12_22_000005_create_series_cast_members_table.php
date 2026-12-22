<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('series_cast_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('show_id')->constrained('series_shows')->cascadeOnDelete();
            $table->unsignedBigInteger('tmdb_person_id');
            $table->string('name');
            $table->string('original_name');
            $table->string('character')->nullable();
            $table->unsignedSmallInteger('episode_count')->default(0);
            $table->string('profile_path')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['show_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('series_cast_members');
    }
};
