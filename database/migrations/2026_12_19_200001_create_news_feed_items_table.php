<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_feed_items', function (Blueprint $table) {
            $table->id();
            $table->char('ulid', 26)->unique();
            $table->foreignId('feed_id')->constrained('news_feeds')->cascadeOnDelete();
            $table->string('guid', 500);
            $table->string('title', 500);
            $table->string('url', 500);
            $table->text('summary')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->unique(['feed_id', 'guid']);
            $table->index(['is_read', 'published_at']);
            $table->index(['feed_id', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_feed_items');
    }
};
