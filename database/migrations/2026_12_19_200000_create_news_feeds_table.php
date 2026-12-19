<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_feeds', function (Blueprint $table) {
            $table->id();
            $table->char('ulid', 26)->unique();
            $table->string('name', 150);
            $table->string('url', 500)->unique();
            $table->string('category', 20);
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });

        DB::statement("ALTER TABLE news_feeds ADD CONSTRAINT news_feeds_category_check CHECK (category IN ('ai', 'security'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('news_feeds');
    }
};
