<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ps_trophies', function (Blueprint $table) {
            $table->string('progress')->nullable()->after('earned_rate');
            $table->decimal('progress_rate', 5, 2)->nullable()->after('progress');
        });
    }

    public function down(): void
    {
        Schema::table('ps_trophies', function (Blueprint $table) {
            $table->dropColumn(['progress', 'progress_rate']);
        });
    }
};
